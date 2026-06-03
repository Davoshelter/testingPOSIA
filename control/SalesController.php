<?php
if (!Session::puede('sales', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Historial de Ventas';
        $paginaIcono  = 'fa-receipt';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Historial de Ventas — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'exportar':
        if (!Session::puede('sales', 'leer')) jsonFail('Sin permiso', 403);
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('sales'));
        exit;
}
