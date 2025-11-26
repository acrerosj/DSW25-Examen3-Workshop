<?php

use Andres\Workshop\DAO\UserDAO;
use Andres\Workshop\Models\User;

require_once '../bootstrap.php';
accessControl($user, 4);


if (isset($_POST['username'], $_POST['password'], $_POST['role_level'])) {
    $userDAO = new UserDAO($conn);
    $newUser = new User(null, $_POST['username'], $_POST['password'], (int)$_POST['role_level']);
    $userDAO->create($newUser);
}

header('Location: userList.php');
exit();