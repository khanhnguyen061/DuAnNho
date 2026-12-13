<?php
  if(!defined('_KHANH')){
    die("Truy cap that bai");
  }
  //Truy van tat ca du lieu 
  function getAll($sql){
    global $conn;
    $stm  = $conn -> prepare($sql);
    $stm -> execute();
    $result = $stm -> fetchAll(PDO::FETCH_ASSOC);
    return $result;
  }
  //Truy van 1 dong du lieu
  function getOne($sql){
    global $conn;
    $stm  = $conn -> prepare($sql);
    $stm -> execute();
    $result = $stm -> fetch(PDO::FETCH_ASSOC);
    return $result;
  }
  //Insert du lieu
  function insert($table, $data){
    global $conn;
    $key = array_keys($data);
    $cot =  implode(',' ,$key);
    $place = ':' . implode(',:' , $key)  ;
    $sql = "INSERT INTO $table ($cot) VALUES ($place)";
    echo $sql;
    $stm  = $conn -> prepare($sql);
    $stm -> execute($data);

  }
  //lay pass
  function getPass($username){
    global $conn;
    $sql = "SELECT password from users WHERE username = '$username'";
    $stm = $conn -> prepare($sql);
    $result = $stm -> execute();
    return $result;
  }
  //update
  function update($table, $data, $condition = ''){
    global $conn;
    $update = '';
    foreach($data as $key => $value){
      $update .= $key . '=:' . $key . ',';
    }
    $update = trim($update, ',');


    if(!empty($condition)){
          $sql = "UPDATE $table SET $update WHERE $condition";
    } else {
          $sql = "UPDATE $table SET $update";
    }
    echo $sql;
    $tmp = $conn -> prepare($sql);

  
    $tmp -> execute($data);
  }
  //xoa 
  function delete($table, $condition = ''){
    global $conn;

    if(!empty($condition)){
      $sql = "DELETE FROM $table WHERE $condition";
    } else {
      $sql = "DELETE FROM $table";
    }
    $stm = $conn -> prepare($sql);

    $stm -> execute();
  }
