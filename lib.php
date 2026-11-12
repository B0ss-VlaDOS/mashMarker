<?php
declare(strict_types=1);

const CORE = '/api/profeducation/core/teacher/v1';
const PLAN = '/api/profeducation/plan/teacher/v1';

final class AppError extends RuntimeException {
    public function __construct(string $message, public int $status = 400, public ?int $upstreamStatus=null) { parent::__construct($message); }
}

require_once __DIR__.'/runtime.php';

function boot(): void {
    date_default_timezone_set('Europe/Moscow');
    ini_set('display_errors','0');
    need(extension_loaded('curl') && extension_loaded('sodium'),'Установите расширения PHP curl и sodium.',503);
    if(remoteRequest()) {
        need(settings()['allow_remote'],'Удалённый доступ выключен в конфигурации.',403);
        need(isHttps(),'Для удалённого доступа необходим HTTPS.',403);
        need(settings()['password_hash']!=='','Для удалённого доступа настройте пароль приложения.',503);
    }
    $sessions=privateDir().'/sessions';
    if(!is_dir($sessions)){ $mask=umask(0077);@mkdir($sessions,0700);umask($mask); }
    need(is_dir($sessions) && is_writable($sessions),'Недоступен каталог PHP-сессий.',503);
    ini_set('session.use_strict_mode','1');
    ini_set('session.gc_maxlifetime','604800');
    session_save_path($sessions);
    session_name('mesh_journal');
    session_set_save_handler(new EncryptedSessions(),true);
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Strict','secure'=>isHttps(),'path'=>rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'),'/').'/']);
    session_start();
    $_SESSION['csrf'] ??= bin2hex(random_bytes(24));
    $_SESSION['owner'] ??= bin2hex(random_bytes(24));
    if(isset($_SESSION['last_seen']) && time()-$_SESSION['last_seen']>settings()['session_idle']) {
        unset($_SESSION['auth_sealed'],$_SESSION['app_authorized']);
    }
    $_SESSION['last_seen']=time();
    hydrateState();
    header('Cache-Control: no-store, private');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
    if(isHttps())header('Strict-Transport-Security: max-age=31536000');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; connect-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
}

function need(bool $condition, string $message, int $status=400): void {
    if (!$condition) throw new AppError($message, $status);
}
function positive(mixed $value, string $label): int {
    need(is_scalar($value) && preg_match('/^[1-9][0-9]*$/D', (string)$value) === 1, 'Некорректное поле: '.$label);
    return (int)$value;
}
function dateISO(string $value): string {
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    need($date !== false && $date->format('Y-m-d') === $value, 'Некорректная дата.');
    return $value;
}
function dmY(string $value): string { return (new DateTimeImmutable($value))->format('d.m.Y'); }
function unwrap(mixed $data): array {
    need(is_array($data), 'МЭШ вернул неожиданный формат данных.', 502);
    if (array_is_list($data)) return $data;
    foreach (['items','data','payload','results'] as $key) {
        if (isset($data[$key]) && is_array($data[$key]) && array_is_list($data[$key])) return $data[$key];
    }
    throw new AppError('Не удалось распознать список в ответе МЭШ. Требуется уточнить адаптер.', 502);
}
function objectData(array $data): array {
    return isset($data['data']) && is_array($data['data']) ? $data['data'] : $data;
}
function headersFromInput(string $source): array {
    need(strlen($source) <= 60000, 'Слишком большой текст авторизации.');
    $allowed = ['auth-token','authorization','profile-id','x-mes-subsystem','x-mes-role','x-mes-globalroleid','cookie','x-csrf-token'];
    $headers=[];
    if (str_starts_with(trim($source), '{')) {
        $parsed=json_decode($source,true);
        need(is_array($parsed), 'Некорректный JSON заголовков.');
        $parsed=$parsed['headers'] ?? $parsed;
        need(is_array($parsed), 'Ожидался объект headers.');
        foreach ($parsed as $name=>$value) if (in_array(strtolower((string)$name),$allowed,true) && is_string($value)) $headers[strtolower((string)$name)]=$value;
    } else {
        // Parse copied cURL as text. Never execute shell commands from user input.
        preg_match('~https://[^\s\x27"<>]+~',$source,$urlMatch);
        $url=parse_url($urlMatch[0] ?? '');
        need(is_array($url) && ($url['scheme'] ?? '')==='https' && ($url['host'] ?? '')==='school.mos.ru'
            && str_starts_with($url['path'] ?? '', '/api/profeducation/'), 'Нужен cURL запроса API СПО с school.mos.ru/api/profeducation/.');
        preg_match_all('/(?:-H|--header)\s+(?:\x27([^\x27]*)\x27|"((?:\\\\.|[^"\\\\])*)")/s',$source,$matches,PREG_SET_ORDER);
        foreach($matches as $match) {
            $line=$match[1] !== '' ? $match[1] : stripcslashes($match[2] ?? '');
            $parts=explode(':',$line,2);
            if(count($parts)===2 && in_array(strtolower(trim($parts[0])),$allowed,true)) $headers[strtolower(trim($parts[0]))]=trim($parts[1]);
        }
        if(preg_match('/(?:-b|--cookie)\s+\x27([^\x27]*)\x27/s',$source,$cookie)) $headers['cookie']=$cookie[1];
        if(preg_match('/(?:-b|--cookie)\s+"([^"\\r\\n]*)"/s',$source,$cookie)) $headers['cookie']=$cookie[1];
    }
    need(!empty($headers['auth-token']) || !empty($headers['authorization']), 'Не найден Auth-Token или Authorization. Скопируйте запрос журнала как cURL (bash) либо вставьте JSON заголовков.');
    foreach($headers as $value) need(!str_contains($value,"\r") && !str_contains($value,"\n"), 'Заголовок содержит перенос строки.');
    $headers['x-mes-subsystem'] ??= 'teacherweb-spo';
    return $headers;
}

class MeshApi {
    public function __construct(private array $headers) {}
    public function call(string $method, string $path, array $query=[], ?array $body=null): array {
        need(in_array($method,['GET','POST'],true), 'Метод не разрешён.');
        need(str_starts_with($path,CORE.'/') || str_starts_with($path,PLAN.'/'), 'Неизвестный адрес API.');
        need(!str_contains($path,'..') && !str_contains($path,'?'), 'Некорректный путь API.');
        $query=array_filter($query,static fn($v)=>$v!==null);
        $url='https://school.mos.ru'.$path.($query ? '?'.http_build_query($query,'','&',PHP_QUERY_RFC3986):'');
        $headers=['Accept: application/json','Content-Type: application/json'];
        foreach($this->headers as $name=>$value) $headers[]=$name.': '.$value;
        $responseHeaders=[];
        $curl=curl_init($url);
        curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>8,CURLOPT_TIMEOUT=>35,
            CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers,
            CURLOPT_HEADERFUNCTION=>static function($ch,string $line) use (&$responseHeaders):int {
                $parts=explode(':',$line,2);if(count($parts)===2)$responseHeaders[strtolower(trim($parts[0]))]=trim($parts[1]);return strlen($line);
            }]);
        if($body!==null)curl_setopt($curl,CURLOPT_POSTFIELDS,json_encode($body,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR));
        $raw=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_RESPONSE_CODE);$errno=curl_errno($curl);curl_close($curl);
        if($raw===false) throw new AppError('Нет ответа МЭШ (сетевая ошибка '.$errno.'). Если выполнялась запись, результат нужно проверить чтением.',502);
        if(in_array($status,[301,302,303,307,308,401],true))throw new AppError('Сессия МЭШ недействительна или истекла. Подключите её заново: план сохранён.',401,$status);
        if($status===403)throw new AppError('МЭШ отказал в доступе. Проверьте профиль, право на занятие и ограничения периода.',403,403);
        if($status===429)throw new AppError('МЭШ ограничил частоту запросов. Очередь остановлена. Подождите перед продолжением.',429,429);
        if($status<200 || $status>=300)throw new AppError('МЭШ вернул HTTP '.$status.'. Операция не подтверждена; проверьте запись в журнале.',502,$status);
        $data=json_decode($raw,true);
        need(is_array($data),'МЭШ вернул не JSON. Проверьте авторизацию.',502);
        return ['data'=>$data,'headers'=>$responseHeaders];
    }
    public function get(string $path,array $query=[]): array { return $this->call('GET',$path,$query)['data']; }
    public function all(string $path,array $query=[]): array {
        $rows=[];$limit=300;
        for($page=1;$page<=100;$page++) {
            $response=$this->call('GET',$path,array_merge($query,['page'=>$page,'per_page'=>$limit]));
            $batch=unwrap($response['data']);$rows=array_merge($rows,$batch);
            $total=(int)($response['headers']['x-pagination-total-pages'] ?? 0);
            $actual=(int)($response['headers']['x-pagination-per-page'] ?? $limit);
            if(($total>0 && $page >= $total) || ($total===0 && count($batch)<max(1,$actual)))return $rows;
        }
        throw new AppError('Слишком много страниц API. Сузьте период.',400);
    }
}

function makeApi(array $headers): MeshApi {
    // A test double can only be injected in a CLI process, never via HTTP or configuration.
    if(PHP_SAPI==='cli' && isset($GLOBALS['meshTestFactory']))return ($GLOBALS['meshTestFactory'])($headers);
    return new MeshApi($headers);
}

function api(): MeshApi {
    need(authData()!==null, 'Сначала подключите сессию МЭШ.',401);
    return makeApi(authData()['headers']);
}

function personName(array $student): string {
    $user=$student['user'] ?? $student['user_info'] ?? $student;
    $name=trim(implode(' ',array_filter([$user['last_name'] ?? '',$user['first_name'] ?? '',$user['middle_name'] ?? ''])));
    return $name ?: (string)($student['name'] ?? $student['short_name'] ?? ('Студент '.$student['id']));
}
function numericId(mixed $value): ?int { return (is_numeric($value) && (int)$value>0) ? (int)$value : null; }
function normalizeLessons(array $schedule,int $teacher,string $from,string $to,?int $groupId=null): array {
    $out=[];
    foreach($schedule as $item) {
        if($groupId!==null && (int)($item['group_id'] ?? 0)!==$groupId)continue;
        $iso=(string)($item['iso_date_time'] ?? '');
        if(!preg_match('/^\d{4}-\d{2}-\d{2}T/',$iso))continue;
        try{$when=(new DateTimeImmutable($iso,new DateTimeZone('Europe/Moscow')))->setTimezone(new DateTimeZone('Europe/Moscow'));}catch(Exception $e){continue;}
        $date=$when->format('Y-m-d');
        if($date<$from || $date>$to || $when->getTimestamp()>time())continue;
        $own=(int)($item['teacher_id'] ?? 0)===$teacher || (!empty($item['replaced']) && (int)($item['replaced_teacher_id'] ?? 0)===$teacher);
        if(!$own)continue;
        // Official SPO journal uses schedule_items.id as schedule_lesson_id (not module_id).
        $id=numericId($item['id'] ?? null);if(!$id)continue;
        $allowed=$item['is_mark_change_allowed'] ?? true;
        $enabled=($allowed===true || $allowed===1 || $allowed==='true');
        $out[$id]=['id'=>$id,'date'=>$date,'time'=>$when->format('H:i'),
            'name'=>(string)($item['lesson_name'] ?? $item['topic_name'] ?? 'Занятие'),
            'topic_id'=>numericId($item['topic_id'] ?? null),'theme_frame_id'=>numericId($item['topic_theme_frame_integration_id'] ?? null),
            'enabled'=>$enabled,'reason'=>$enabled?'':'Изменение оценок недоступно или формат разрешения не распознан',
            'group_id'=>(int)($item['group_id'] ?? 0),'teacher_id'=>$teacher];
    }
    $out=array_values($out);usort($out,static fn($a,$b)=>[$a['date'],$a['time'],$a['id']]<=>[$b['date'],$b['time'],$b['id']]);
    return $out;
}
function normalizeForms(array $forms,?int $educationLevel=null): array {
    $out=[];
    foreach($forms as $form) {
        $grade=$form['grade_system'] ?? [];
        $type=strtolower((string)($grade['type'] ?? ''));
        $gradeId=numericId($form['grade_system_id'] ?? $grade['id'] ?? null);
        $id=numericId($form['id'] ?? null);
        if(!$id || !$gradeId || $type!=='five' || !empty($form['is_exam']) || !empty($form['deleted_at']))continue;
        if($educationLevel && isset($form['education_level_id']) && (int)$form['education_level_id']!==$educationLevel)continue;
        $weight=$form['weight'] ?? 1;
        if(!is_numeric($weight) || (float)$weight<=0)continue;
        $out[$id]=['id'=>$id,'name'=>(string)($form['name'] ?? $form['short_name'] ?? 'Форма '.$id),'grade_system_id'=>$gradeId,'weight'=>(float)$weight];
    }
    return array_values($out);
}
function markKey(int $student,int $lesson): string { return $student.':'.$lesson; }
function markValue(array $mark): string {
    return (string)($mark['name'] ?? $mark['values'][0]['grade']['origin'] ?? $mark['values'][0]['grade']['five'] ?? '?');
}
function marksMap(array $marks): array {
    $out=[];
    foreach($marks as $mark) {
        if(!empty($mark['deleted_at']))continue;
        $student=numericId($mark['student_profile_id'] ?? null);$lesson=numericId($mark['schedule_lesson_id'] ?? null);
        if($student && $lesson)$out[markKey($student,$lesson)][]=$mark;
    }
    return $out;
}
function loadMarks(MeshApi $api,array $context,?int $studentId=null): array {
    // Read all marks of the group: created_at in SPO is not necessarily the lesson date.
    return $api->all(CORE.'/marks',['group_ids'=>(string)$context['group']['id'],'subject_id'=>$context['group']['subject_id'] ?? null,
        'academic_year_id'=>$context['year_id'],'student_profile_id'=>$studentId]);
}
function demoContext(): array {
    $students=[];
    foreach(['Александров Алексей','Белов Михаил','Васильева Анна','Громов Иван','Данилова Мария','Егоров Максим'] as $i=>$name)$students[]=['id'=>100+$i,'name'=>$name];
    $lessons=[];$id=200;
    foreach(['2026-11-02','2026-11-03','2026-11-05','2026-11-06'] as $date)foreach(['09:00','09:50'] as $time)$lessons[]=['id'=>$id++,'date'=>$date,'time'=>$time,'name'=>'Практическое занятие','topic_id'=>300,'theme_frame_id'=>null,'enabled'=>true,'reason'=>'','group_id'=>1,'teacher_id'=>1];
    return ['mode'=>'demo','group'=>['id'=>1,'name'=>'ИС-21 · Демонстрационная группа','subject_id'=>1],'year_id'=>1,'teacher_id'=>1,
        'students'=>$students,'lessons'=>$lessons,'forms'=>[['id'=>1,'name'=>'Устный ответ','grade_system_id'=>1,'weight'=>1],['id'=>2,'name'=>'Практическая работа','grade_system_id'=>1,'weight'=>1],['id'=>3,'name'=>'Самостоятельная работа','grade_system_id'=>1,'weight'=>1]],
        'marks'=>[['id'=>900,'student_profile_id'=>100,'schedule_lesson_id'=>200,'name'=>'5','control_form_id'=>1]],'from'=>'2026-11-02','to'=>'2026-11-08','warnings'=>[]];
}

function buildPlan(array $context,array $selected,array $enabledForms): array {
    need(count($selected)>0,'Выберите хотя бы одного студента.');
    $forms=array_values(array_filter($context['forms'],static fn($f)=>in_array((string)$f['id'],array_map('strval',$enabledForms),true)));
    need(count($forms)>0,'Выберите хотя бы один доступный вариант «За что оценка».');
    $students=array_column($context['students'],null,'id');$existing=marksMap($context['marks']);$rows=[];
    foreach($selected as $id=>$value) {
        $id=positive($id,'Студент');need(isset($students[$id]),'Студент отсутствует в загруженной группе.');
        need(in_array((int)$value,[2,3,4,5],true),'Базовая оценка должна быть от 2 до 5.');
        foreach($context['lessons'] as $lesson) {
            $key=markKey($id,$lesson['id']);$marks=$existing[$key] ?? [];$form=$forms[random_int(0,count($forms)-1)];
            $rows[$key]=['key'=>$key,'student_id'=>$id,'lesson_id'=>$lesson['id'],'grade'=>(int)$value,'form_id'=>$form['id'],
                'state'=>$marks?'existing':($lesson['enabled']?'ready':'blocked'),'message'=>$marks?'Уже есть: '.implode(', ',array_map('markValue',$marks)):$lesson['reason']];
        }
    }
    need(count($rows)>0,'За этот период нет занятий.');need(count($rows)<=5000,'План слишком большой: выберите меньше студентов или более короткий период.');
    return ['id'=>bin2hex(random_bytes(16)),'created_at'=>time(),'rows'=>$rows,'mode'=>$context['mode'],'frozen'=>false,'forms'=>array_column($forms,null,'id')];
}

function payloadFor(array $row,array $lesson,array $form,int $teacher): array {
    return ['comment'=>'','is_exam'=>false,'is_criterion'=>false,'is_point'=>false,'point_date'=>null,
        'schedule_lesson_id'=>$lesson['id'],'student_profile_id'=>$row['student_id'],'teacher_id'=>$teacher,
        'control_form_id'=>$form['id'],'weight'=>$form['weight'],
        'theme_frame_integration_id'=>$lesson['theme_frame_id'],'course_lesson_topic_id'=>$lesson['theme_frame_id']?null:$lesson['topic_id'],
        'grade_origins'=>[['grade_origin'=>(string)$row['grade'],'grade_system_id'=>$form['grade_system_id']]],'grade_system_type'=>false];
}

function connect(array $input): array {
    $headers=headersFromInput((string)($input['source'] ?? ''));
    $teacher=positive(($input['teacher_id'] ?? '') ?: ($headers['profile-id'] ?? ''),'ID профиля преподавателя');
    if(isset($headers['profile-id']))need((int)$headers['profile-id']===$teacher,'ID преподавателя должен совпадать с Profile-Id выбранного учительского профиля. Скопируйте запрос нужного профиля.');
    $client=makeApi($headers);
    $profile=objectData($client->get(CORE.'/teacher_profiles/'.$teacher));
    need((int)($profile['id'] ?? 0)===$teacher,'МЭШ вернул другой профиль преподавателя.');
    $years=$client->all(CORE.'/academic_years');
    $year=array_values(array_filter($years,static fn($y)=>!empty($y['current_year']) || !empty($y['is_current'])))[0] ?? null;
    if(!$year)foreach($years as $candidate) {
        $begin=$candidate['begin_date'] ?? ''; $end=$candidate['end_date'] ?? '';
        $b=strtotime($begin);$e=strtotime($end);
        if($b && $e && $b<=time() && $e>=time()){$year=$candidate;break;}
    }
    $auth=['headers'=>$headers,'teacher_id'=>$teacher,'school_id'=>$profile['school_id'] ?? null,'name'=>personName($profile),
        'year_id'=>$year['id'] ?? null,'years'=>array_map(static fn($y)=>['id'=>$y['id'],'name'=>$y['name'] ?? (string)$y['id']],$years)];
    if(isset($_SESSION['context']) && ($_SESSION['context']['mode']!=='live' || $_SESSION['context']['teacher_id']!==$teacher))unset($_SESSION['context'],$_SESSION['plan']);
    $_SESSION['auth_sealed']=seal($auth);audit('mesh_connected');session_regenerate_id(true);persistState();
    return authMetadata();
}

function liveContext(array $input): array {
    $client=api();$groupId=positive($input['group_id'] ?? '', 'Группа');$yearId=positive($input['year_id'] ?? '', 'Учебный год');
    $from=dateISO((string)($input['from'] ?? ''));$to=dateISO((string)($input['to'] ?? ''));
    need($from<=$to,'Дата начала должна быть не позже даты окончания.');
    need((strtotime($to)-strtotime($from))/86400<=92,'Выберите период не более 93 дней.');
    need($to<=date('Y-m-d'),'Проставление оценок на будущие занятия не поддерживается.');
    $group=objectData($client->get(PLAN.'/groups/'.$groupId,['academic_year_id'=>$yearId]));
    need((int)($group['id'] ?? 0)===$groupId,'Не удалось подтвердить группу.');
    need(empty($group['is_metagroup']),'Метагруппы пока не поддерживаются: выберите обычную учебную группу.');
    $teacher=authData()['teacher_id'];
    $schedule=$client->all(PLAN.'/schedule_items',scheduleQuery(['year_id'=>$yearId,'group'=>['id'=>$groupId],'from'=>$from,'to'=>$to,'teacher_id'=>$teacher]));
    $students=$client->all(CORE.'/student_profiles',['academic_year_id'=>$yearId,'group_ids'=>(string)$groupId,'with_groups'=>'true','with_user_info'=>'true']);
    $education=numericId($group['education_level_id'] ?? null);
    if(!$education && !empty($group['class_level_id'])) {
        $levels=$client->all(CORE.'/class_levels');
        foreach($levels as $level)if((int)$level['id']===(int)$group['class_level_id'])$education=numericId($level['education_level_id'] ?? null);
    }
    need($education!==null,'Не определён уровень образования группы. Нельзя безопасно выбрать доступные формы контроля.');
    $forms=$client->all(CORE.'/control_forms',['academic_year_id'=>$yearId,'school_id'=>authData()['school_id'],'subject_id'=>$group['subject_id'] ?? null,
        'education_level_id'=>$education,'with_grade_system'=>'true','with_deleted'=>'false']);
    $context=['mode'=>'live','group'=>['id'=>$groupId,'name'=>$group['name'] ?? 'Группа '.$groupId,'subject_id'=>$group['subject_id'] ?? null],
        'year_id'=>$yearId,'teacher_id'=>$teacher,'education_level_id'=>$education,'students'=>array_map(static fn($s)=>['id'=>positive($s['id'] ?? '', 'ID студента'),'name'=>personName($s)],$students),
        'lessons'=>normalizeLessons($schedule,$teacher,$from,$to,$groupId),'forms'=>normalizeForms($forms,$education),'from'=>$from,'to'=>$to,'warnings'=>[]];
    need(count($context['students'])>0,'В группе нет студентов.');
    need(count($context['lessons'])>0,'За период не найдены ваши занятия с распознанной датой. Проверьте группу, профиль и период.');
    need(count($context['forms'])>0,'Не найдены доступные неэкзаменационные формы с пятибалльной шкалой.');
    $context['marks']=loadMarks($client,$context);
    $context['warnings'][]='Загружен текущий состав группы. Для студентов, переведённых в середине периода, проверьте даты обучения вручную.';
    $context['warnings'][]='Одна колонка — один элемент расписания МЭШ. Объединённые часы не размножаются искусственно.';
    return $context;
}

function publicPlan(array $plan): array {
    $plan['form_ids']=array_map('intval',array_keys($plan['forms']));
    unset($plan['forms']);$plan['rows']=array_values($plan['rows']);return $plan;
}

function editPlan(array $input): array {
    need(isset($_SESSION['plan']), 'Сначала сформируйте план.');$plan=$_SESSION['plan'];
    need(hash_equals($plan['id'],(string)($input['plan_id'] ?? '')),'План устарел. Обновите таблицу.',409);
    need(!$plan['frozen'],'План уже отправлен на сохранение. Сначала загрузите журнал заново.',409);
    need(time()-$plan['created_at']<1800,'План устарел. Загрузите журнал заново.',409);
    $edits=$input['edits'] ?? [];need(is_array($edits),'Некорректные изменения.');
    foreach($edits as $edit) {
        $key=(string)($edit['key'] ?? '');need(isset($plan['rows'][$key]),'Неизвестная ячейка.');
        $row=&$plan['rows'][$key];if(!in_array($row['state'],['ready','omitted'],true))continue;
        if(!empty($edit['omit'])){$row['state']='omitted';$row['message']='Исключено';continue;}
        need(in_array($edit['grade'] ?? null,[2,3,4,5],true),'Оценка должна быть от 2 до 5.');
        $formId=positive($edit['form_id'] ?? '', 'Форма контроля');need(isset($plan['forms'][$formId]),'Форма контроля недоступна.');
        $row['grade']=$edit['grade'];$row['form_id']=$formId;$row['state']='ready';$row['message']='';
    }
    $_SESSION['plan']=$plan;return publicPlan($plan);
}

function scheduleQuery(array $context,?array $ids=null): array {
    $query=['academic_year_id'=>$context['year_id'],'group_ids'=>(string)$context['group']['id'],
        'from'=>$context['from'],'to'=>$context['to'],'teacher_id'=>$context['teacher_id'],
        'with_group_class_subject_info'=>'false','with_course_calendar_info'=>'true',
        'with_lesson_info'=>'true','with_rooms_info'=>'false','with_availability_info'=>'true'];
    if($ids!==null)$query['ids']=implode(',',array_map('intval',$ids));
    return $query;
}
function refreshEligibility(MeshApi $client,array $context,array &$plan): void {
    $forms=normalizeForms($client->all(CORE.'/control_forms',['academic_year_id'=>$context['year_id'],'school_id'=>authData()['school_id'],
        'subject_id'=>$context['group']['subject_id'],'education_level_id'=>$context['education_level_id'],'with_grade_system'=>'true','with_deleted'=>'false']),$context['education_level_id']);
    $availableForms=array_column($forms,null,'id');
    $students=$client->all(CORE.'/student_profiles',['academic_year_id'=>$context['year_id'],'group_ids'=>(string)$context['group']['id']]);
    $availableStudents=array_fill_keys(array_column($students,'id'),true);
    $schedule=$client->all(PLAN.'/schedule_items',scheduleQuery($context));
    $lessons=array_column(normalizeLessons($schedule,$context['teacher_id'],$context['from'],$context['to'],$context['group']['id']),null,'id');
    $original=array_column($context['lessons'],null,'id');
    $legacyMessages=['Занятие изменилось или стало недоступно. Перезагрузите журнал.','Изменились формы контроля или состав группы. Загрузите журнал заново.'];
    foreach($plan['rows'] as &$row) {
        // Recheck only rows blocked before any write. Never reset unknown, saved or omitted rows.
        $retryable=$row['state']==='blocked' && (!empty($row['block_reason']) || in_array($row['message'] ?? '',$legacyMessages,true));
        if($row['state']!=='ready' && !$retryable)continue;
        $form=$availableForms[$row['form_id']] ?? null;$lesson=$lessons[$row['lesson_id']] ?? null;
        $reason=null;$message='';
        if(!isset($availableStudents[$row['student_id']])){$reason='student_missing';$message='Студент отсутствует в актуальном составе группы.';}
        elseif(!$form || $form['grade_system_id']!==$plan['forms'][$row['form_id']]['grade_system_id'] || (float)$form['weight']!==(float)$plan['forms'][$row['form_id']]['weight']){$reason='control_form_changed';$message='Изменилась форма контроля или её вес. Загрузите журнал заново.';}
        elseif(!$lesson){$reason='lesson_missing';$message='Занятие не найдено при повторной загрузке расписания. Выполните сверку.';}
        elseif(!$lesson['enabled']){$reason='lesson_unavailable';$message='Изменение оценок за занятие недоступно по данным МЭШ.';}
        elseif($lesson['topic_id']!==$original[$row['lesson_id']]['topic_id'] || $lesson['theme_frame_id']!==$original[$row['lesson_id']]['theme_frame_id']){$reason='lesson_topic_changed';$message='Изменилась привязка занятия к теме. Загрузите журнал заново.';}
        $row['state']=$reason?'blocked':'ready';$row['message']=$message;
        if($reason)$row['block_reason']=$reason;else unset($row['block_reason']);
    }
    unset($row);
}

function preflight(array $input): array {
    checkedPlanId($input);
    if(!$_SESSION['plan']['frozen'])editPlan($input);
    $plan=&$_SESSION['plan'];$context=&$_SESSION['context'];
    assertContextAuth($context);
    need(!array_filter($plan['rows'],static fn($r)=>in_array($r['state'],['unknown','auth_required'],true)),
        'Сначала выполните сверку неопределённых записей и обновите сессию МЭШ.',409);
    if($context['mode']==='live') {
        $client=api();$context['marks']=loadMarks($client,$context);
        refreshEligibility($client,$context,$plan);
    }
    $existing=marksMap($context['marks']);$count=0;
    foreach($plan['rows'] as &$row)if($row['state']==='ready') {
        if(isset($existing[$row['key']])){$row['state']='existing';$row['message']='Оценка уже появилась в журнале';}else $count++;
    }
    unset($row);$plan['frozen']=true;$plan['checked_at']=time();persistState();
    audit('plan_checked',['plan_id'=>$plan['id'],'count'=>$count]);
    return ['plan'=>publicPlan($plan),'count'=>$count,'blocked_count'=>count(array_filter($plan['rows'],static fn($r)=>$r['state']==='blocked'))];
}

function checkedPlanId(array $input): void {
    need(isset($_SESSION['plan'],$_SESSION['context']),'Сохранённого плана нет.');
    need(hash_equals($_SESSION['plan']['id'],(string)($input['plan_id'] ?? '')),'План устарел. Восстановите актуальный план.',409);
}
function assertContextAuth(array $context): void {
    if($context['mode']==='live')need(authData()!==null && authData()['teacher_id']===$context['teacher_id'],
        'Подключите сессию того преподавателя, для которого создан план.',401);
}
function matchesRow(array $mark,array $row): bool {
    return (int)($mark['student_profile_id'] ?? 0)===$row['student_id']
        && (int)($mark['schedule_lesson_id'] ?? 0)===$row['lesson_id']
        && (int)($mark['control_form_id'] ?? 0)===$row['form_id'] && markValue($mark)===(string)$row['grade'];
}
function saveOne(array $input): array {
    checkedPlanId($input);$plan=&$_SESSION['plan'];$context=&$_SESSION['context'];
    need($plan['frozen'] && time()-($plan['checked_at'] ?? 0)<1800,'Перед продолжением повторно проверьте план.',409);
    $key=(string)($input['key'] ?? '');need(isset($plan['rows'][$key]),'Неизвестная ячейка.');$row=&$plan['rows'][$key];
    if($row['state']!=='ready')return ['row'=>$row,'stop'=>in_array($row['state'],['unknown','error','auth_required'],true)];
    $lesson=array_column($context['lessons'],null,'id')[$row['lesson_id']];$form=$plan['forms'][$row['form_id']];
    if($context['mode']==='demo') {
        $context['marks'][]=['id'=>random_int(1000,999999),'student_profile_id'=>$row['student_id'],'schedule_lesson_id'=>$row['lesson_id'],'control_form_id'=>$form['id'],'name'=>(string)$row['grade']];
        $row['state']='saved';$row['message']='Демо: сохранено';persistState();return ['row'=>$row,'stop'=>false];
    }
    assertContextAuth($context);$client=api();$lock=lockCell($row['student_id'],$row['lesson_id']);
    try {
        $wait=settings()['pause_ms']/1000-(microtime(true)-($_SESSION['last_post_at'] ?? 0));
        if($wait>0)usleep((int)($wait*1000000));
        $existing=marksMap(loadMarks($client,$context,$row['student_id']));
        if(isset($existing[$key])){$row['state']='existing';$row['message']='Уже есть оценка; пропущено';persistState();return ['row'=>$row,'stop'=>false];}
        $receipt=readReceipt($row['student_id'],$row['lesson_id']);
        if($receipt && in_array($receipt['row']['state'],['unknown','saved'],true)) {
            $row['state']='unknown';$row['message']='Есть незавершённая или ранее подтверждённая операция по этой ячейке. Нужна сверка с МЭШ.';
            $row['attempt_at']=$receipt['row']['attempt_at'] ?? $receipt['saved_at'];persistState();return ['row'=>$row,'stop'=>true];
        }
        $schedule=unwrap($client->get(PLAN.'/schedule_items',scheduleQuery($context,[$lesson['id']])));
        $fresh=array_column(normalizeLessons($schedule,$context['teacher_id'],$context['from'],$context['to'],$context['group']['id']),null,'id')[$lesson['id']] ?? null;
        need($fresh && $fresh['enabled'] && $fresh['topic_id']===$lesson['topic_id'] && $fresh['theme_frame_id']===$lesson['theme_frame_id'],
            'Занятие изменилось или недоступно. Оценка не отправлена; загрузите журнал заново.',409);
        $payload=payloadFor($row,$lesson,$form,$context['teacher_id']);
        $row['state']='unknown';$row['message']='Запрос начат; требуется подтверждение чтением';$row['attempt_at']=time();
        // Both the cross-session receipt and full plan are durable before POST.
        storeReceipt($row,$plan['id']);persistState();
        audit('write_started',['plan_id'=>$plan['id'],'student_id'=>$row['student_id'],'lesson_id'=>$row['lesson_id']]);
        $writeError=null;$postedId=null;$_SESSION['last_post_at']=microtime(true);
        try{$result=objectData($client->call('POST',CORE.'/marks',[],$payload)['data']);$postedId=numericId($result['id'] ?? null);}catch(Throwable $e){$writeError=$e;}
        $verified=null;
        for($attempt=0;$attempt<2 && !$verified;$attempt++) {
            if($attempt)usleep(250000);
            try {
                if($postedId){$candidate=objectData($client->get(CORE.'/marks/'.$postedId));if(matchesRow($candidate,$row))$verified=$candidate;}
                if(!$verified)foreach(marksMap(loadMarks($client,$context,$row['student_id']))[$key] ?? [] as $candidate)if(matchesRow($candidate,$row)){$verified=$candidate;break;}
            }catch(Throwable $e){break;}
        }
        if($verified) {
            $row['state']='saved';$row['message']='Подтверждено чтением';$row['mark_id']=$verified['id'] ?? null;
        } elseif($writeError instanceof AppError && $writeError->upstreamStatus===401) {
            $row['state']='auth_required';$row['message']='МЭШ отклонил запрос: сессия истекла. Подключите её заново и выполните сверку.';unset($_SESSION['auth_sealed']);
        } else $row['message']=$writeError instanceof AppError?$writeError->getMessage():'Запись не подтверждена. Выполните сверку; автоматического повторного POST нет.';
        storeReceipt($row,$plan['id']);persistState();
        audit('write_finished',['plan_id'=>$plan['id'],'student_id'=>$row['student_id'],'lesson_id'=>$row['lesson_id'],'mark_id'=>$row['mark_id'] ?? null,'state'=>$row['state']]);
        return ['row'=>$row,'stop'=>$row['state']!=='saved'];
    } finally {flock($lock,LOCK_UN);fclose($lock);}
}
function reconcilePlan(array $input): array {
    checkedPlanId($input);$context=&$_SESSION['context'];$plan=&$_SESSION['plan'];
    assertContextAuth($context);
    if($context['mode']==='live'){$client=api();$context['marks']=loadMarks($client,$context);refreshEligibility($client,$context,$plan);}
    $map=marksMap($context['marks']);
    foreach($plan['rows'] as &$row) {
        if(!in_array($row['state'],['unknown','auth_required','ready'],true))continue;
        $matches=$map[$row['key']] ?? [];
        if($matches){
            $found=null;foreach($matches as $mark)if(matchesRow($mark,$row)){$found=$mark;break;}
            if($found){$row['state']='saved';$row['mark_id']=$found['id'];$row['message']='Подтверждено сверкой';}
            else {$row['state']='existing';$row['message']='В ячейке уже есть другая оценка; пропущено';}
        } elseif($row['state']==='auth_required'){$row['state']='ready';$row['message']='Сессия обновлена; оценка отсутствует';}
        elseif($row['state']==='unknown')$row['message']='Оценка пока не найдена. Нужна ручная проверка в МЭШ перед разрешением повторной записи.';
        if($context['mode']==='live' && $row['state']!=='unknown' && isset($row['attempt_at']))storeReceipt($row,$plan['id']);
    }
    unset($row);persistState();audit('plan_reconciled',['plan_id'=>$plan['id']]);return knownState();
}
function confirmAbsent(array $input): array {
    checkedPlanId($input);need(($input['confirmed_absent'] ?? false)===true,'Подтвердите ручную проверку ячейки в МЭШ.');
    $plan=&$_SESSION['plan'];$context=$_SESSION['context'];assertContextAuth($context);$key=(string)($input['key'] ?? '');
    need(isset($plan['rows'][$key]) && $plan['rows'][$key]['state']==='unknown','Нет неопределённой операции.');$row=&$plan['rows'][$key];
    need(time()-($row['attempt_at'] ?? time())>=120,'После неизвестного результата подождите не менее двух минут и выполните сверку.',409);
    $lock=lockCell($row['student_id'],$row['lesson_id']);
    try {
        if($context['mode']==='live'){
            $client=api();
            for($i=0;$i<2;$i++){
                if($i)usleep(500000);
                need(!isset(marksMap(loadMarks($client,$context,$row['student_id']))[$key]),'В ячейке найдена оценка. Выполните сверку вместо повторной записи.',409);
            }
            $receipt=readReceipt($row['student_id'],$row['lesson_id']);
            need(!$receipt || ($receipt['owner']===$_SESSION['owner'] && ($receipt['row']['attempt_at'] ?? 0)<=($row['attempt_at'] ?? 0)),
                'Операция принадлежит другой сессии. Используйте исходную сессию для сверки.',409);
            $released=$row;$released['state']='released';storeReceipt($released,$plan['id']);
        }
        $row['state']='ready';$row['message']='Отсутствие подтверждено вручную и чтением';persistState();
        audit('retry_explicitly_authorized',['plan_id'=>$plan['id'],'student_id'=>$row['student_id'],'lesson_id'=>$row['lesson_id']]);
        return publicPlan($plan);
    }finally{flock($lock,LOCK_UN);fclose($lock);}
}
