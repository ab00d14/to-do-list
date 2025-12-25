



<?php


try{
    $data = "mysql:host=localhost;dbname=todo_db";
    $username = "root";
    $password = "";

    $pdo = new PDO($data , $username , $password);

    // echo "connected successfully";
}catch(PDOException $ex){
  $ex->getMessage();
}



?>