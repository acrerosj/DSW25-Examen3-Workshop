<?php

use Andres\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';
accessControl($user, 2);

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    if (isset($_POST['name'], $_POST['description'], $_POST['capacity'])) {
        $workshopDAO = new WorkshopDAO($conn);
        $workshop = $workshopDAO->get($_GET['id']);

        $workshop->setName($_POST['name']);
        $workshop->setDescription($_POST['description']);
        $workshop->setCapacity($_POST['capacity']);

        $workshopDAO->update($workshop);

    }
}

header('Location: workshopList.php');
exit();