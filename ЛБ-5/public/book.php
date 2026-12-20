<?php
date_default_timezone_set('Europe/Moscow');
if ($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: request.html');exit;}
$event=filter_input(INPUT_POST,'event');
$phone=preg_replace('/[ ()-]/','',filter_input(INPUT_POST,'phone')?:'');
$date=filter_input(INPUT_POST,'date')?:'';
$guests=filter_input(INPUT_POST,'guests',FILTER_VALIDATE_INT);
$day=DateTimeImmutable::createFromFormat('!Y-m-d',$date);
if (!in_array($event,['room','actors','party','class','table'],true)
    || !preg_match('/^(?:\+7|7|8)?[0-9]{10}$/D',$phone)
    || !$day || $day->format('Y-m-d')!==$date || $date<date('Y-m-d') || $guests<1 || $guests>30) {
    http_response_code(422);$message='Проверьте телефон, дату и число гостей. Заявка не отправлена.';
} else {
    $dir=dirname(__DIR__).'/data';
    if (!is_dir($dir)) mkdir($dir,0700,true);
    $line=json_encode(compact('event','phone','date','guests')).PHP_EOL;
    if(file_put_contents($dir.'/requests.txt',$line,FILE_APPEND|LOCK_EX)===strlen($line)){
        header('Location: thanks.html',true,303);exit;
    }
    http_response_code(500);$message='Не удалось сохранить заявку. Повторите позже.';
}
?>
<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Заявка</title><link href="cafe.css" rel="stylesheet"><main class="wrap"><h1>Заявка</h1><p><?= $message ?></p><a href="request.html">Вернуться к форме</a></main></html>
