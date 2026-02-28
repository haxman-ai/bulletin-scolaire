<?php

namespace Notes\App\Controller;

use Notes\App\Repository\MentionRepository;
use Notes\App\Repository\UserRepository;

use Notes\App\Repository\NoteRepository;

class BulletinController
{
private UserRepository $userRepository;

public function __construct()
{
$this->userRepository = new UserRepository();
}

public function index()
{
$users = $this->userRepository->findAll();
require_once('src/view/index.phtml');
}

public function show()
{
$id = $_GET['id'];
$user = $this->userRepository->findById($id);

$noteRepository = new NoteRepository();
$notes = $noteRepository->findByuser($id);
$mentionrepository = new MentionRepository();
$mention = $mentionrepository->findByUser($id);

require_once('src/view/show.phtml');
}



public function add()
{

  $id = $_GET['id'];
  
    require_once('src/view/add.phtml');
    

}


public function save($id)
{
    $id = $_GET['id'];
    $mention = $_POST['mention'];
    $commentaire = $_POST['commentaire'];

    $bulletinRepository = new MentionRepository();
    $bulletinRepository->save($id, $mention, $commentaire);

    header('Location: ?action=show&id=' . $id);
}






}











