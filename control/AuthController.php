<?php
require_once ROOT . '/model/services/AuthService.php';

$op       = $_GET['op'] ?? 'login';
$email    = trim($_POST['email']    ?? '');
$password =      $_POST['password'] ?? '';

switch ($op) {

    case 'login':
        $loginError = '';
        $loginConfig = [];
        try {
            require_once ROOT . '/model/services/ConfigService.php';
            $loginConfig = ConfigService::obtener();
        } catch (\Throwable) {}

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (AuthService::autenticar($email, $password)) {
                header('Location: ' . url('dashboard'));
                exit;
            }

            $loginError = 'Correo o contraseña incorrectos, o usuario inactivo.';
        }

        require ROOT . '/view/auth/frmLogin.php';
        break;

    case 'logout':
        if (!Session::verificarCsrf($_GET['_csrf'] ?? '')) {
            header('Location: ' . url('dashboard'));
            exit;
        }
        AuthService::cerrarSesion();
        header('Location: ' . url('auth', 'login'));
        exit;
}
