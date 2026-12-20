<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(24));
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],field('csrf'))) {
    http_response_code(403); exit('Обновите страницу и повторите отправку.');
}
function field($name) {return is_string($_POST[$name]??null) ? $_POST[$name] : '';}
function e($s) {return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8');}
function token(){echo '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';}
function done($message,$to='index.php'){
    $_SESSION['note']=$message;header("Location: $to",true,303);exit;
}
// Блокировка охватывает проверку уникальности и добавление строки.
function records($name,$entry=null){
    $dir=dirname(__DIR__).'/data';
    if (!is_dir($dir)) mkdir($dir,0700,true);
    $f=fopen("$dir/$name.txt",'a+');
    if (!$f || !flock($f,$entry ? LOCK_EX : LOCK_SH)) exit('Хранилище недоступно.');
    rewind($f);$rows=[];
    while (($line=fgets($f))!==false) {
        parse_str($line,$row);
        if ($entry && $name==='users' && ($row['username']===$entry['username'] || strcasecmp($row['email'],$entry['email'])===0)){
            fclose($f);return false;
        }
        $rows[]=$row;
    }
    if ($entry) {
        $line=http_build_query($entry,'','&')."\n";
        if (fwrite($f,$line)!==strlen($line) || !fflush($f)) exit('Ошибка записи.');
    }
    fclose($f);return $rows;
}
function top($title){
?><!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?></title><link rel="stylesheet" href="guestbook.css"></head><body>
<header><a class="brand" href="index.php">ВВ / Гостевая</a><div class="reg">
<?php if(isset($_SESSION['username'])): ?>Привет, <?=e($_SESSION['username'])?>!
<form action="logout.php" method="post"><?php token();?><button>Выйти</button></form>
<?php else: ?>Гость <a href="login.php">Войти</a> <a href="registration.php">Регистрация</a><?php endif;?>
</div></header><main><h1><?=e($title)?></h1>
<?php if(isset($_SESSION['note'])): ?><p class="notice" role="status"><?=e($_SESSION['note'])?></p><?php unset($_SESSION['note']);endif;
}
function bottom(){echo '</main></body></html>';}
