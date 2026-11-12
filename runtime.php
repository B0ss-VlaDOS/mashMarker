<?php
declare(strict_types=1);

function settings(): array {
    static $config;
    if($config!==null)return $config;
    $local=[];$file=getenv('MESH_CONFIG');
    if($file){
        if(!is_file($file))throw new RuntimeException('MESH_CONFIG file not found');
        $local=require $file;
        if(!is_array($local))throw new RuntimeException('MESH_CONFIG must return an array');
    }
    $read=static fn(string $key,mixed $default)=>$local[$key] ?? (getenv($key)!==false?getenv($key):$default);
    $config=['data_dir'=>$read('MESH_DATA_DIR','/var/tmp/mesh-journal-'.substr(hash('sha256',__DIR__),0,16)),
        'allow_remote'=>filter_var($read('MESH_ALLOW_REMOTE',false),FILTER_VALIDATE_BOOL),
        'password_hash'=>(string)$read('MESH_PASSWORD_HASH',''),
        'session_idle'=>(int)$read('MESH_SESSION_IDLE',3600),
        'retention_days'=>(int)$read('MESH_RETENTION_DAYS',30),
        'pause_ms'=>(int)$read('MESH_PAUSE_MS',800)];
    if($config['session_idle']<300 || $config['session_idle']>86400 || $config['retention_days']<1 || $config['retention_days']>365
        || $config['pause_ms']<200 || $config['pause_ms']>30000)throw new RuntimeException('Invalid MESH configuration limits');
    return $config;
}
function privateDir(): string {
    static $directory;if($directory)return $directory;
    need(extension_loaded('sodium'),'Для работы требуется расширение PHP sodium.',503);
    $path=rtrim((string)settings()['data_dir'],'/');
    need(str_starts_with($path,'/') && !is_link($path),'MESH_DATA_DIR должен быть абсолютным путём без символической ссылки.',503);
    if(!is_dir($path)){
        $mask=umask(0077);$ok=@mkdir($path,0700,true);umask($mask);
        need($ok || is_dir($path),'PHP не может создать приватный каталог данных. Проверьте MESH_DATA_DIR.',503);
    }
    $real=realpath($path);$web=realpath(__DIR__);
    $document=realpath($_SERVER['DOCUMENT_ROOT'] ?? __DIR__) ?: $web;
    need($real!==false && $real!==$document && !str_starts_with($real,$document.'/') && $real!==$web && !str_starts_with($real,$web.'/'),
        'Приватные данные должны находиться вне DocumentRoot.',503);
    $mode=fileperms($real)&0777;
    need(($mode&0077)===0,'Приватный каталог данных должен иметь права 0700.',503);
    need(is_writable($real),'PHP не может записать данные в MESH_DATA_DIR.',503);
    $directory=$real;return $real;
}
function masterKey(): string {
    static $key;if($key!==null)return $key;
    $mask=umask(0077);$init=fopen(privateDir().'/.key-lock','c+');umask($mask);
    need($init!==false,'Не удалось заблокировать инициализацию хранилища.',503);flock($init,LOCK_EX);
    $path=privateDir().'/master.key';
    if(!is_file($path)){
        $mask=umask(0077);$handle=@fopen($path,'x+b');umask($mask);
        if($handle){
            flock($handle,LOCK_EX);$new=random_bytes(SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
            if(fwrite($handle,$new)!==strlen($new)){fclose($handle);throw new AppError('Не удалось сохранить ключ шифрования.',503);}
            fflush($handle);if(function_exists('fsync'))fsync($handle);flock($handle,LOCK_UN);fclose($handle);
        }
    }
    $handle=@fopen($path,'rb');need($handle!==false,'Не удалось прочитать ключ шифрования.',503);
    flock($handle,LOCK_SH);$key=stream_get_contents($handle);flock($handle,LOCK_UN);fclose($handle);
    need(strlen($key)===SODIUM_CRYPTO_SECRETBOX_KEYBYTES,'Ключ повреждён. Восстановите его из резервной копии.',503);
    flock($init,LOCK_UN);fclose($init);return $key;
}
function seal(array $data): string {
    $nonce=random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
    return base64_encode($nonce.sodium_crypto_secretbox(json_encode($data,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR),$nonce,masterKey()));
}
function unseal(string $encoded): array {
    $raw=base64_decode($encoded,true);need($raw!==false && strlen($raw)>SODIUM_CRYPTO_SECRETBOX_NONCEBYTES,'Повреждены зашифрованные данные.',503);
    $json=sodium_crypto_secretbox_open(substr($raw,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),substr($raw,0,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),masterKey());
    need($json!==false,'Данные не расшифрованы. Проверьте master.key.',503);
    $data=json_decode($json,true,64,JSON_THROW_ON_ERROR);need(is_array($data),'Некорректное хранилище.',503);return $data;
}
function atomicStore(string $file,array $data): void {
    $encoded=seal($data);$mask=umask(0077);$temp=tempnam(privateDir(),'.write-');umask($mask);
    need($temp!==false,'Не удалось создать файл записи.',503);
    $handle=fopen($temp,'wb');
    if(!$handle){@unlink($temp);throw new AppError('Не удалось открыть файл записи.',503);}
    $written=fwrite($handle,$encoded);$ok=$written===strlen($encoded) && fflush($handle);
    if($ok && function_exists('fsync'))$ok=fsync($handle);
    fclose($handle);
    if(!$ok || !rename($temp,$file)){@unlink($temp);throw new AppError('Не удалось надёжно сохранить состояние. Запись в МЭШ остановлена.',503);}
}
function stateFile(): string {return privateDir().'/state-'.$_SESSION['owner'].'.bin';}
function persistState(): void {
    if(!isset($_SESSION['owner']))return;
    $data=['saved_at'=>time(),'context'=>$_SESSION['context'] ?? null,'plan'=>$_SESSION['plan'] ?? null];
    if(isset($_SESSION['plan']))atomicStore(privateDir().'/job-'.$_SESSION['owner'].'-'.$_SESSION['plan']['id'].'.bin',$data);
    atomicStore(stateFile(),$data);
}
function hydrateState(): void {
    $path=stateFile();
    if(!is_file($path))return;
    $data=unseal((string)file_get_contents($path));
    if(isset($data['context']))$_SESSION['context']=$data['context'];else unset($_SESSION['context']);
    if(isset($data['plan']))$_SESSION['plan']=$data['plan'];else unset($_SESSION['plan']);
}
function authData(): ?array {
    return isset($_SESSION['auth_sealed'])?unseal($_SESSION['auth_sealed']):null;
}
function authMetadata(): array {
    $auth=authData();return ['connected'=>$auth!==null,'teacher'=>$auth['name'] ?? null,'teacher_id'=>$auth['teacher_id'] ?? null,
        'year_id'=>$auth['year_id'] ?? null,'years'=>$auth['years'] ?? [],'app_authorized'=>appAuthorized(),
        'has_plan'=>isset($_SESSION['plan']),'pause_ms'=>settings()['pause_ms']];
}
function remoteRequest(): bool {return !in_array($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',['127.0.0.1','::1'],true);}
function isHttps(): bool {return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off';}
function appAuthorized(): bool {
    return settings()['password_hash']==='' ? !remoteRequest() : !empty($_SESSION['app_authorized']);
}
function loginApp(string $password): array {
    need(settings()['password_hash']!=='','Пароль приложения не настроен.',503);
    $file=privateDir().'/login-'.hash('sha256',$_SERVER['REMOTE_ADDR'] ?? 'cli').'.json';
    $mask=umask(0077);$handle=fopen($file,'c+');umask($mask);need($handle!==false,'Не удалось проверить ограничение входа.',503);
    flock($handle,LOCK_EX);$data=json_decode(stream_get_contents($handle),true) ?: ['since'=>time(),'failures'=>0];
    if(time()-$data['since']>900)$data=['since'=>time(),'failures'=>0];
    $blocked=$data['failures']>=5;$valid=!$blocked && password_verify($password,settings()['password_hash']);
    $data['failures']=$valid?0:$data['failures']+1;
    rewind($handle);ftruncate($handle,0);fwrite($handle,json_encode($data));fflush($handle);flock($handle,LOCK_UN);fclose($handle);
    need(!$blocked,'Слишком много попыток. Повторите через 15 минут.',429);
    need($valid,'Неверный пароль приложения.',401);
    session_regenerate_id(true);$_SESSION['app_authorized']=true;return ['app_authorized'=>true];
}
function audit(string $event,array $details=[]): void {
    // No names, cookies, token, cURL or request bodies in operational logs.
    $allowed=array_intersect_key($details,array_flip(['plan_id','student_id','lesson_id','mark_id','state','status','request_id','count']));
    $line=json_encode(['time'=>gmdate('c'),'event'=>$event,'owner'=>substr($_SESSION['owner'] ?? 'cli',0,8)]+$allowed,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";
    $path=privateDir().'/audit-'.gmdate('Y-m-d').'.jsonl';$mask=umask(0077);$handle=fopen($path,'ab');umask($mask);
    need($handle!==false,'Журнал аудита недоступен. Проверьте диск и права.',503);
    flock($handle,LOCK_EX);$ok=fwrite($handle,$line)===strlen($line) && fflush($handle);flock($handle,LOCK_UN);fclose($handle);
    need($ok,'Не удалось записать аудит. Проверьте свободное место.',503);
}
function cellName(int $student,int $lesson): string {return hash('sha256','school.mos.ru:'.$student.':'.$lesson);}
function receiptPath(int $student,int $lesson): string {return privateDir().'/cell-'.cellName($student,$lesson).'.bin';}
function lockCell(int $student,int $lesson): mixed {
    $mask=umask(0077);$handle=fopen(privateDir().'/lock-'.cellName($student,$lesson),'c+');umask($mask);
    need($handle!==false,'Не удалось заблокировать ячейку.',503);
    if(!flock($handle,LOCK_EX|LOCK_NB)){fclose($handle);throw new AppError('Эта ячейка уже обрабатывается. Повторите проверку позже.',409);}
    return $handle;
}
function readReceipt(int $student,int $lesson): ?array {
    $path=receiptPath($student,$lesson);return is_file($path)?unseal((string)file_get_contents($path)):null;
}
function storeReceipt(array $row,string $planId): void {
    atomicStore(receiptPath($row['student_id'],$row['lesson_id']),['saved_at'=>time(),'owner'=>$_SESSION['owner'],'plan_id'=>$planId,'row'=>$row]);
}
function knownState(): array {
    need(isset($_SESSION['context']),'Сохранённого журнала нет.');
    return ['context'=>$_SESSION['context'],'plan'=>isset($_SESSION['plan'])?publicPlan($_SESSION['plan']):null];
}
function jobHistory(): array {
    $paths=glob(privateDir().'/job-'.$_SESSION['owner'].'-*.bin') ?: [];
    usort($paths,static fn($a,$b)=>filemtime($b)<=>filemtime($a));$result=[];
    foreach(array_slice($paths,0,30) as $path){
        $data=unseal((string)file_get_contents($path));$plan=$data['plan'];$counts=array_count_values(array_column($plan['rows'],'state'));
        $result[]=['id'=>$plan['id'],'date'=>$plan['created_at'],'group'=>$data['context']['group']['name'],'mode'=>$plan['mode'],'counts'=>$counts];
    }
    return $result;
}
function restoreJob(string $id): array {
    need(preg_match('/^[a-f0-9]{32}$/D',$id)===1,'Некорректный ID плана.');
    $path=privateDir().'/job-'.$_SESSION['owner'].'-'.$id.'.bin';need(is_file($path),'План не найден в этой сессии.',404);
    $data=unseal((string)file_get_contents($path));$_SESSION['plan']=$data['plan'];$_SESSION['context']=$data['context'];persistState();return knownState();
}

final class EncryptedSessions extends SessionHandler implements SessionUpdateTimestampHandlerInterface {
    public function read(string $id): string|false {
        $value=parent::read($id);
        if($value===false || $value==='')return $value;
        // Older prototype sessions are intentionally not imported.
        if(!str_starts_with($value,'MJ1.'))return '';
        return (string)(unseal(substr($value,4))['session'] ?? '');
    }
    public function write(string $id,string $data): bool {return parent::write($id,'MJ1.'.seal(['session'=>$data]));}
    public function validateId(string $id): bool {return preg_match('/^[a-zA-Z0-9,-]{16,128}$/D',$id)===1 && is_file(session_save_path().'/sess_'.$id);}
    public function updateTimestamp(string $id,string $data): bool {return $this->write($id,$data);}
}
