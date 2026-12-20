<?php
require 'common.php';
$reg=$reg??false;
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim(field('username'));$password=field('password');
    if ($reg){
        $email=trim(field('email'));
        if (!preg_match('/^[\pL\d_-]{2,30}$/uD',$username) || !filter_var($email,FILTER_VALIDATE_EMAIL)
            || !preg_match('/^.{8,}$/usD',$password) || strlen($password)>72 || str_contains($password,chr(0)) || $password!==field('repeat'))
            done('Проверьте имя, почту и оба пароля.','registration.php');
        if (records('users',['username'=>$username,'password'=>password_hash($password,PASSWORD_DEFAULT),'email'=>$email])===false)
            done('Имя или почта уже заняты.','registration.php');
        done('Регистрация завершена. Войдите под своим именем.','login.php');
    }
    foreach(records('users') as $row) {
        if ($username===$row['username'] && password_verify($password,$row['password'])){
            session_regenerate_id(true);$_SESSION['username']=$username;done('Вы вошли в аккаунт.');
        }
    }
    done('Неверное имя или пароль.','login.php');
}
top($reg?'Регистрация':'Вход');?>
<form method="post"><?php token();?>
<label>Имя пользователя<input name="username" maxlength="30" required autocomplete="username"></label>
<?php if($reg):?><p>Имя от 2 до 30 символов. Можно использовать буквы, цифры, дефис и подчёркивание. Пароль от 8 символов до 72 байт.</p>
<label>Почта<input type="email" name="email" required></label><?php endif;?>
<label>Пароль<input type="password" name="password" required autocomplete="<?=$reg?'new':'current'?>-password"></label>
<?php if($reg):?><label>Повторите пароль<input type="password" name="repeat" required autocomplete="new-password"></label><?php endif;?>
<button><?=$reg?'Зарегистрироваться':'Войти'?></button></form><?php bottom();?>
