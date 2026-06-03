<?php
if (!Session::puede('purchases', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Órdenes de Compra';
        $paginaIcono  = 'fa-cart-flatbed';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Órdenes de Compra — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('purchases', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'recibir':
        if (!Session::puede('purchases', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'eliminar':
        if (!Session::puede('purchases', 'eliminar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('purchases'));
        exit;
}
