<?php
if (!Session::puede('customers', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Clientes';
        $paginaIcono  = 'fa-users';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Clientes — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('customers', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'eliminar':
        if (!Session::puede('customers', 'eliminar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('customers'));
        exit;
}
