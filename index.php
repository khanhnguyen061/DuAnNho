<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start(); // tao moi phien lam viec
ob_start(); // header, cookies tranh loi~

require_once 'config.php';
require_once './manager_course/includes/connect.php';
require_once './manager_course/includes/database.php';
require_once './manager_course/templates/layout/index.php';

$module = _MODULES;
$action = _ACTION;
if(!empty($_GET['module'])){
    $module = $_GET['module'];
}

if(!empty($_GET['action'])){
    $action = $_GET['action'];
}

$path = './manager_course/modules/' . $module . '/' . $action . '.php';

if(!empty($path)){
    if(file_exists($path)){
        require_once $path;
    } else {
        require_once './manager_course/error/404.php';
    }
} else require_once './manager_course/error/500.php';