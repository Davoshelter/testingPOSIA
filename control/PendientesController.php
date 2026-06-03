<?php
if (!Session::puede('pendientes', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Pendientes';
        $paginaIcono  = 'fa-piggy-bank';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Pendientes — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('pendientes', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'cerrar-periodo':
        if (!Session::puede('pendientes', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('pendientes'));
        exit;
}
