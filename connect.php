<?php
    
try {
    $option = array(
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8", // ho tro tieng viet
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // day loi vao he thong
    );

    $conn = new PDO ("mysql:host=$host; dbname=$dbname", $userdb, $password, $option);
} catch (Exception $ex){
    echo 'Loi ket noi: ' . $ex->getMessage();
}
