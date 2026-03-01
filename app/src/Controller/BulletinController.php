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


public function save()
{
    $id = $_GET['id'];
    $mention = $_POST['mention'];
    $commentaire = $_POST['commentaire'];
    $bulletinRepository = new MentionRepository();
    $bulletinRepository->save($id, $mention, $commentaire);

    header('Location: ?action=show&id='. $id);
}


public function delete()
{
   if(isset($_GET['id'])){
     
   $id_user = $_GET['id_user'];
   $id = $_GET['id'];
   $bulletinRepository = new MentionRepository();
   $bulletinRepository->delete($id);

   header('Location: ?action=show&id=' . $id_user);
   exit;

   }



}

public function update()
{
    $id = $_GET['id'];
    $id_user = $_GET['id_user'];

    $mentionrepository = new MentionRepository();
    $mention = $mentionrepository->findBYID($id);

    if(!empty($_POST)){

      $mention = ($_POST['mention']);
      $comment = ($_POST['comment']);
      $mentionrepository = new MentionRepository();
      $mentionrepository->update($id,$mention,$comment);

      header('location: ?action=show&id='. $id_user);
      exit;


    }
      
     require 'src/view/update.phtml';


}





}











