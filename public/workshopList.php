<?php

use Andres\Workshop\DAO\ReservationDAO;
use Andres\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';

$title = "Listado de talleres";
include '../src/views/header.php';

$workshopDAO = new WorkshopDAO($conn);
$workshops = $workshopDAO->getAll();
$reservationDAO = new ReservationDAO($conn);
?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripcion</th>
                <th>Capacity</th>
                <th>Eliminar</th>
                <th>Editar</th>
                <th>Nº personas</th>
                <th>Reservar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($workshops as $workshop): ?>
                <tr>
                    <td><?= $workshop->getId() ?></td>
                    <td><?= htmlspecialchars($workshop->getName()) ?></td>
                    <td><?= htmlspecialchars($workshop->getDescription()) ?></td>
                    <td><?= $workshop->getCapacity() ?></td>
                    <td>
                        <?php if ($user && $user->getRoleLevel() >= 3 ) { ?>
                            <a href="workshopDelete.php?id=<?= $workshop->getId() ?>">Eliminiar</a>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($user && $user->getRoleLevel() >= 2 ) { ?>
                            <a href="workshopEdit.php?id=<?= $workshop->getId() ?>">Editar</a>
                        <?php } ?>
                    </td>
                    <td>
                        <?= $reservationDAO->countPersons($workshop->getId()) ?>
                    </td>
                    <td>
                        <form action="reservation.php" method="post">
                            <input type="hidden" name="workshop_id" value="<?= $workshop->getId() ?>">
                            <input type="number" name="persons" min="0" max="5" value="<?= $reservationDAO->getReservation($user->getId(), $workshop->getId()) ?>">
                            <input type="submit" value="reservar">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php
include '../src/views/footer.php';
?>