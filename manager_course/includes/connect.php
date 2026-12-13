<?php

if(!defined('_KHANH')){
    die("Truy cap that bai");
  }
try {
    if(class_exists('PDO')){
        $option = array(
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8", // ho tro tieng viet
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // day loi vao he thong
    );
    $conn = new PDO(_DRIVER . ':host=' . _HOST . ';dbname=' . _DB, _USER, _PASSWORD, $option);    
    }
    
} catch (Exception $ex){
        echo 'Loi ket noi: ' . $ex->getMessage();
}
?>

