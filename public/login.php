<?php

use Andres\Workshop\DAO\UserDAO;

require_once '../bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] === "POST") && isset($_POST['name'], $_POST['password'])) {
    $userDAO = new UserDAO($conn);
    $user = $userDAO->login($_POST['name'], $_POST['password']);

    if ($user) {
        $_SESSION['user_id'] = $user->getId();
        header('Location: /');
        exit();
    } else {
        $error= "Error en el usuario o la contraseña";
    }
} 

$title ="Acceso de usuario";
include '../src/views/header.php';

if (isset($error)) {
    printf('<p class="error">%s</p>', $error);
}
?>
<form action="login.php" method="post">
    <p>
        <input type="text" name="name" placeholder="usuario...">
    </p>
    <p>
        <input type="password" name="password" placeholder="contraseña...">
    </p>
    <p>
        <input type="submit" value="Entrar">
    </p>
</form>
<?php
include '../src/views/footer.php';
?>