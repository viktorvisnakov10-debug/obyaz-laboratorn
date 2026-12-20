<?php
require 'common.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $_SESSION=[];session_destroy();
}
header('Location: index.php',true,303);
