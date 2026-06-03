<?php
if (!Session::puede('dashboard', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

$paginaTitulo = 'Dashboard';
$paginaIcono  = 'fa-chart-pie';
require ROOT . '/view/layout/header.php';
echo '<p style="padding:20px">Dashboard — en construcción.</p>';
require ROOT . '/view/layout/footer.php';
