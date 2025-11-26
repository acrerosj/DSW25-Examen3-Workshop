<?php

use Andres\Workshop\DAO\UserDAO;

require_once '../bootstrap.php';
accessControl($user, 4);

$title = "Listado de usuarios";
include '../src/views/header.php';

$userDAO = new UserDAO($conn);
$users = $userDAO->getAll();

?>
<p>
    <a href="userCreate.php" class="btn">Nuevo usuario</a>
</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de Usuario</th>
                <th>Nivel de Rol</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user->getId() ?></td>
                    <td><?= htmlspecialchars($user->getUsername()) ?></td>
                    <td><?= $user->getRoleLevel() ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php
include '../src/views/footer.php';
?>