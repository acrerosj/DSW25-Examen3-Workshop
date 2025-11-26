<?php
require_once '../bootstrap.php';
accessControl($user, 4);

$title = "Página de Inicio";
include '../src/views/header.php';
?>
    <form action="userStore.php" method="post">
        <div>
            <label for="username">Nombre de Usuario:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div>
            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label for="role_level">Nivel de Rol:</label>
            <input type="number" id="role_level" name="role_level" required min="1" max="4">
        </div>
        <div>
            <button type="submit">Crear Usuario</button>
        </div>
    </form>
<?php
include '../src/views/footer.php';
?>