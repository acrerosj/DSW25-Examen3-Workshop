<?php

use Andres\Workshop\DAO\WorkshopDAO;

require_once '../bootstrap.php';
accessControl($user, 2);

$title = "Editar taller";
include '../src/views/header.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $workshopDAO = new WorkshopDAO($conn);
    $workshop = $workshopDAO->get($_GET['id']);
?>
    <form action="workshopUpdate.php?id=<?= $workshop->getId() ?>" method="post">
        <div>
            <label for="name">Nombre de Taller:</label>
            <input type="text" id="name" name="name" required value="<?= $workshop->getName() ?>">
        </div>
        <div>
            <label for="description">Descripción:</label>
            <textarea name="description" id="description"><?= $workshop->getDescription() ?></textarea>
        </div>
        <div>
            <label for="capacity">Capacidad:</label>
            <input type="number" id="capacity" name="capacity" required min="1" max="400" value="<?= $workshop->getCapacity() ?>">
        </div>
        <div>
            <button type="submit">Modificar Taller</button>
        </div>
    </form>
<?php
} else {
    echo "<p>El Id no es válido</p>";
}
include '../src/views/footer.php';
?>