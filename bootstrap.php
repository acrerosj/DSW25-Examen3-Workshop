<?php

use Andres\Workshop\DAO\UserDAO;
use Andres\Workshop\Database;

session_start();


require_once '../vendor/autoload.php';

try {
    $conn = Database::getConnection();
} catch (Exception $e) {
    die('Error de conexión con BD: ' . $e->getMessage());
}

$user = null;
if (isset($_SESSION['user_id'])) {
    $userDAO = new UserDAO($conn);
    $user = $userDAO->get($_SESSION['user_id']);
}

function accessControl($user, $level) {
    if (!($user && $user->getRoleLevel()>=$level)) {
        header('Location: forbidden.php');
        exit();
    }
}