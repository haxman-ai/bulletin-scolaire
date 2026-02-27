<?php

namespace Notes\App\Repository;

use PDO;

class NoteRepository
{
    public function findByUser($id_user)
    {
        $sql = "SELECT id, subject, result FROM note WHERE id_user = :id_user";
        $pdo = new PDO('mysql:dbname=bulletin;host=mysql;charset=utf8', 'user', 'pwd');
        $request = $pdo->prepare($sql);
        $request->execute([':id_user' => $id_user]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
}
    






