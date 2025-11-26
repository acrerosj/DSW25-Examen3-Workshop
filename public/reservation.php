<?php

use Andres\Workshop\DAO\ReservationDAO;

require '../bootstrap.php';
accessControl($user, 1);

if (isset($_POST['workshop_id'], $_POST['persons'])) {
    // Crear el registro con el user_id, workshop_id, persons;
    $reservationDAO = new ReservationDAO($conn);
    $reservationDAO->reserve($user->getId(), $_POST['workshop_id'], $_POST['persons']);
}

header('Location: workshopList.php');