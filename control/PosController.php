<?php
if (!Session::puede('pos', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Punto de Venta';
        $paginaIcono  = 'fa-cash-register';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Punto de Venta — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'nueva-venta':
        if (!Session::puede('pos', 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('pos'));
        exit;
}
