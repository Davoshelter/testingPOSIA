<?php
if (!Session::puede('caja', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Corte de Caja';
        $paginaIcono  = 'fa-vault';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Corte de Caja — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'abrir':
        if (!Session::puede('caja', 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'cerrar':
        if (!Session::puede('caja', 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('caja'));
        exit;
}
