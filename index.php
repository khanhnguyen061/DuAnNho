<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start(); // tao moi phien lam viec
ob_start(); // header, cookies tranh loi~

require_once 'config.php';

require_once './manager_course/modules/auth/login.php';