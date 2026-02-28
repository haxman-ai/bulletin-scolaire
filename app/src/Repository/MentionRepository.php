<?php


namespace Notes\App\Repository;

use PDO;

class MentionRepository
{
    public function findByUser($id)
    {
        $sql = "SELECT * FROM appreciation WHERE id_user = :id";
        $pdo = new PDO('mysql:dbname=bulletin;host=mysql;charset=utf8', 'user', 'pwd');
        $request = $pdo->prepare($sql);
        $request->execute([':id' => $id]);
        return $request->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function save($id,$mention,$commentaire)

    {   $sql = "INSERT INTO appreciation (comment, mention, id_user) VALUES (:comment, :mention, :id_user)";
        $pdo = new PDO('mysql:dbname=bulletin;host=mysql;charset=utf8', 'user', 'pwd');
        $request = $pdo->prepare($sql);
        $request->execute([':id_user' => $id, ':mention'=>$mention,':comment'=>$commentaire]);
        



    }


}

    



