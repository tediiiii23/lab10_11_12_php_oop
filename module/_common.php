<?php
function esc(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function db():Database{return new Database();}
function redirectTo(string $module,string $message):never{$_SESSION['flash']=$message;header('Location: /lab10_php_oop/'.$module.'/index');exit;}
function flash():void{if(isset($_SESSION['flash'])){echo '<p class="ok">'.esc($_SESSION['flash']).'</p>';unset($_SESSION['flash']);}}
function validateText(string $v,int $min=1,int $max=200):bool{return strlen(trim($v))>=$min&&strlen(trim($v))<=$max;}
