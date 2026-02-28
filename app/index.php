<?php

use Notes\App\Controller\BulletinController;

require 'vendor/autoload.php';

if(isset($_GET['action'])) {
    $route = $_GET['action'];
} else {
    $route = 'index';
}

$bulletinController = new BulletinController;

if ($route === 'index') {
    $bulletinController->index();
} elseif ($route === 'show') {
    $bulletinController->show();
} elseif ($route === 'add') {
    $bulletinController->add();
} elseif ($route === 'update') {
    $bulletinController->update();
} elseif ($route === 'delete') {
    $bulletinController->delete();
}elseif($route === 'save'){
    $bulletinController->save();
}