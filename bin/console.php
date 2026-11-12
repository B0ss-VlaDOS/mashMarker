<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/lib.php';
try {
    $command=$argv[1] ?? 'help';
    if($command==='password-hash'){
        $password=stream_get_contents(STDIN);$password=rtrim($password,"\r\n");
        need(strlen($password)>=12,'Используйте пароль не короче 12 символов.');
        echo password_hash($password,PASSWORD_DEFAULT).PHP_EOL;exit;
    }
    if($command==='doctor'){
        $dir=privateDir();$sample=['check'=>bin2hex(random_bytes(16))];
        need(unseal(seal($sample))===$sample,'Проверка шифрования не пройдена.');
        echo json_encode(['version'=>'1.0.1','php'=>PHP_VERSION,'curl'=>extension_loaded('curl'),'sodium'=>extension_loaded('sodium'),
            'data_dir'=>$dir,'writable'=>is_writable($dir),'encryption'=>'OK','remote'=>settings()['allow_remote'],
            'password_configured'=>settings()['password_hash']!=='','retention_days'=>settings()['retention_days']],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES).PHP_EOL;exit;
    }
    if($command==='cleanup'){
        $cutoff=time()-settings()['retention_days']*86400;$removed=0;$preserved=0;
        foreach(glob(privateDir().'/*') ?: [] as $path){
            if(!is_file($path) || filemtime($path)>=$cutoff)continue;
            $base=basename($path);
            if(str_starts_with($base,'audit-') || str_starts_with($base,'login-')){if(unlink($path))$removed++;continue;}
            if(!preg_match('/^(state|job|cell)-[a-f0-9-]+\.bin$/D',$base))continue;
            $data=unseal((string)file_get_contents($path));
            $rows=$data['plan']['rows'] ?? (isset($data['row'])?[$data['row']]:[]);
            if(array_filter($rows,static fn($r)=>in_array($r['state'],['unknown','auth_required'],true))){$preserved++;continue;}
            if(unlink($path))$removed++;
        }
        echo 'Удалено файлов: '.$removed.'; сохранено с неопределёнными операциями: '.$preserved.PHP_EOL;
        echo 'Ключ, блокировки и неопределённые операции автоматически не удаляются.'.PHP_EOL;exit;
    }
    echo "Команды:\n  doctor         Проверка окружения и шифрования\n  password-hash  Хеш пароля из STDIN (минимум 12 символов)\n  cleanup        Удаление старых завершённых данных\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
