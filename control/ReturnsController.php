<?php
if (!Session::puede('returns', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Devoluciones';
        $paginaIcono  = 'fa-rotate-left';
        require ROOT . '/view/layout/header.php';
        echo '<p style="padding:20px">Devoluciones — en construcción.</p>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'procesar':
        if (!Session::puede('returns', 'crear')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        jsonOk('En construcción');
        break;

    default:
        header('Location: ' . url('returns'));
        exit;
}
