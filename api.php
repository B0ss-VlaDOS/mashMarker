<?php
// JSON endpoint. Authentication secrets are never returned to the browser.
declare(strict_types=1);
require __DIR__.'/lib.php';
$requestId=bin2hex(random_bytes(8));
try {
    if(in_array($_SERVER['REQUEST_METHOD'] ?? '',['GET','HEAD'],true) && str_contains($_SERVER['HTTP_ACCEPT'] ?? '','text/html')){
        header('Location: ./',true,303);exit;
    }
    boot();header('Content-Type: application/json; charset=utf-8');header('X-Request-Id: '.$requestId);
    if($_SERVER['REQUEST_METHOD']!=='POST')header('Allow: POST');
    need($_SERVER['REQUEST_METHOD']==='POST','Это служебный API. Откройте главную страницу помощника, а не api.php.',405);
    need(str_starts_with(strtolower($_SERVER['CONTENT_TYPE'] ?? ''),'application/json'),'Ожидался Content-Type application/json.',415);
    need(hash_equals($_SESSION['csrf'],$_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''),'Обновите страницу: проверка сессии не пройдена.',403);
    $raw=file_get_contents('php://input',false,null,0,3000001);need(strlen($raw)<=3000000,'Слишком большой запрос.',413);
    $input=json_decode($raw,true,64,JSON_THROW_ON_ERROR);need(is_array($input),'Ожидался JSON.');
    $action=$input['action'] ?? '';
    if(!in_array($action,['status','login'],true))need(appAuthorized(),'Войдите в приложение.',401);
    if($action==='save_one'){ignore_user_abort(true);set_time_limit(180);}
    switch($action) {
        case 'status': $data=appAuthorized()?authMetadata():['app_authorized'=>false,'connected'=>false];break;
        case 'login': $data=loginApp((string)($input['password'] ?? ''));break;
        case 'logout': unset($_SESSION['auth_sealed'],$_SESSION['app_authorized']);session_regenerate_id(true);$data=['app_authorized'=>appAuthorized(),'connected'=>false];break;
        case 'connect': $data=connect($input);break;
        case 'disconnect': unset($_SESSION['auth_sealed']);audit('mesh_disconnected');$data=authMetadata();break;
        case 'check_auth':
            $auth=authData();need($auth!==null,'Подключите сессию МЭШ.',401);
            $profile=objectData(api()->get(CORE.'/teacher_profiles/'.$auth['teacher_id']));
            need((int)($profile['id'] ?? 0)===$auth['teacher_id'],'Не подтверждён профиль учителя.',403);$data=authMetadata();break;
        case 'resume': $data=knownState();break;
        case 'history': $data=jobHistory();break;
        case 'restore_job': $data=restoreJob((string)($input['plan_id'] ?? ''));break;
        case 'reconcile': $data=reconcilePlan($input);break;
        case 'confirm_absent': $data=confirmAbsent($input);break;
        case 'diagnostics':
            $data=['version'=>'1.0.1','php'=>PHP_VERSION,'curl'=>extension_loaded('curl'),'sodium'=>extension_loaded('sodium'),
                'storage'=>is_writable(privateDir()),'https'=>isHttps(),'local'=>!remoteRequest(),'connected'=>authData()!==null,
                'queue'=>'Пошаговая; браузер должен оставаться открытым','pause_ms'=>settings()['pause_ms']];break;
        case 'demo': $_SESSION['context']=demoContext();unset($_SESSION['plan']);$data=$_SESSION['context'];break;
        case 'load': $_SESSION['context']=liveContext($input);unset($_SESSION['plan']);$data=$_SESSION['context'];break;
        case 'plan':
            need(isset($_SESSION['context']),'Сначала загрузите журнал.');
            need(!isset($_SESSION['plan']) || !$_SESSION['plan']['frozen'],'После начала записи сначала загрузите журнал заново.',409);
            $_SESSION['plan']=buildPlan($_SESSION['context'],$input['students'] ?? [],$input['forms'] ?? []);$data=publicPlan($_SESSION['plan']);
            audit('plan_created',['plan_id'=>$_SESSION['plan']['id'],'count'=>count($_SESSION['plan']['rows'])]);break;
        case 'edit': $data=editPlan($input);break;
        case 'preflight': $data=preflight($input);break;
        case 'save_one': $data=saveOne($input);break;
        default: throw new AppError('Неизвестное действие.');
    }
    if(!in_array($action,['status','login','check_auth','diagnostics','resume'],true))persistState();
    echo json_encode(['ok'=>true,'data'=>$data,'request_id'=>$requestId],JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
} catch(AppError $e) {
    if($e->upstreamStatus===401)unset($_SESSION['auth_sealed']);
    http_response_code($e->status);header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>false,'error'=>$e->getMessage(),'request_id'=>$requestId,'auth_expired'=>$e->upstreamStatus===401],JSON_UNESCAPED_UNICODE);
} catch(JsonException $e) {
    http_response_code(400);echo json_encode(['ok'=>false,'error'=>'Некорректный JSON.','request_id'=>$requestId],JSON_UNESCAPED_UNICODE);
} catch(Throwable $e) {
    // Exception messages can contain secrets. Log only type and code location.
    error_log('mesh-journal '.$requestId.' '.get_class($e).' '.basename($e->getFile()).':'.$e->getLine());
    http_response_code(500);header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>false,'error'=>'Ошибка сервера. Код для журнала Apache: '.$requestId,'request_id'=>$requestId],JSON_UNESCAPED_UNICODE);
}
