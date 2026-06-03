<?php
if (!Session::puede('quotations', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Cotizaciones';
        $paginaIcono  = 'fa-file-invoice';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Cotizaciones — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('quotations', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'cambiar-estado':
        if (!Session::puede('quotations', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    case 'eliminar':
        if (!Session::puede('quotations', 'eliminar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('quotations'));
        exit;
}
