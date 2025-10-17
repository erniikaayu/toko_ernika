<?php

define('BASE_URL', '/toko_ernika/'); 

if (!session_id()) session_start();

function ucase($s){
    return mb_strtoupper(trim($s), 'UTF-8');
}

function flash($msg, $type='success'){
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function show_flash(){
    if (isset($_SESSION['flash'])){
        $f = $_SESSION['flash'];
        $type = in_array($f['type'], ['success','danger','warning','info']) ? $f['type'] : 'info';
        echo "<div class='alert alert-{$type}' role='alert'>{$f['msg']}</div>";
        unset($_SESSION['flash']);
    }
}

function redirect($url){
    header("Location: {$url}");
    exit;
}
