<?php
if (!Session::puede('reports', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$paginaTitulo = 'Reportes';
$paginaIcono  = 'fa-chart-bar';
require ROOT . '/view/layout/header.php';
echo '<p style="padding:20px">Reportes — en construcción.</p>';
require ROOT . '/view/layout/footer.php';
