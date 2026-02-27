<?php

namespace Notes\App\Repository;

use PDO;

class UserRepository 
{public function findAll()
{
    $sql = "SELECT id, lastname, firstname FROM user";
    $pdo = new PDO('mysql:dbname=bulletin;host=mysql;charset=utf8', 'user', 'pwd');
    $request = $pdo->prepare($sql);
    $request->execute();
    return $request->fetchAll(PDO::FETCH_ASSOC);
}
   

     public function findById($id)
{
    $sql = "SELECT * FROM user WHERE id = :id";
    $pdo = new PDO('mysql:dbname=bulletin;host=mysql;charset=utf8', 'user', 'pwd');
    $request = $pdo->prepare($sql);
    $request->execute([':id' => $id]);
    return $request->fetch(PDO::FETCH_ASSOC);
}









}