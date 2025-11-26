<?php

use Andres\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';
accessControl($user, 3);

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $workshopDAO = new WorkshopDAO($conn);
    $workshopDAO->delete($id);
}

header('Location: workshopList.php');
exit();