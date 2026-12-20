<?php
require 'common.php';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    if (!isset($_SESSION['username'])) done('Сначала войдите в аккаунт.');
    $theme=trim(field('theme'));$text=trim(field('text'));
    if (!preg_match('/^.{1,80}$/uD',$theme) || !preg_match('/^.{1,2000}$/usD',$text)) done('Заполните тему до 80 символов и текст до 2000 символов.');
    records('guestbook',['username'=>$_SESSION['username'],'theme'=>$theme,'text'=>$text]);
    done('Комментарий был успешно добавлен.');
}
top('Гостевая книга');
if(isset($_SESSION['username'])): ?>
<form method="post"><?php token();?>
<label>Тема сообщения<input name="theme" required maxlength="80"></label>
<label>Текст сообщения<textarea name="text" required maxlength="2000" rows="5"></textarea></label>
<button>Опубликовать</button></form>
<?php else: ?><p class="notice">Чтобы оставить сообщение, <a href="registration.php">зарегистрируйтесь</a> или <a href="login.php">войдите</a>.</p><?php endif;?>
<h2>Сообщения</h2>
<?php $rows=records('guestbook'); if (!$rows): ?><p>Здесь пока нет сообщений.</p>
<?php else: ?><table class="table" aria-label="Записи гостей"><?php foreach(array_reverse($rows) as $row): ?>
<tbody><tr class="main"><th>Автор · <?=e($row['username'])?></th><th><?=e($row['theme'])?></th></tr>
<tr class="text"><td colspan="2"><?=e($row['text'])?></td></tr></tbody>
<?php endforeach;?></table><?php endif;bottom();?>
