<?php
require_once __DIR__ . '/loginController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = filter_input(INPUT_POST, 'correo', FILTER_SANITIZE_EMAIL);
    $contrasena = filter_input(INPUT_POST, 'contrasena', FILTER_SANITIZE_STRING);

    if ($correo && $contrasena) {
        $controller = new LoginController();
        $user = $controller->login($correo, $contrasena);

        if ($user) {
            session_start();
            $_SESSION['correo'] = $user['correo'];
            $_SESSION['rol'] = $user['rol'];
            $_SESSION['id_usuario'] = $user['id_usuario'];

            // Redirección según rol
            if ($user['rol'] === 'administrador') {
                header("Location: ../../views/dashboardAdministrador.php");
            } else {
                header("Location: ../../views/dashboardAdoptante.php");
            }
            exit();
        } else {
            header("Location: ../../views/loginViews/loginUsuario.php?error=credenciales");
            exit();
        }
    } else {
        header("Location: ../../views/loginViews/loginUsuario.php?error=datos_vacios");
        exit();
    }
}