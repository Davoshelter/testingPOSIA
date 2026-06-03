<?php
$paginaTitulo = $modLabel;
$paginaIcono  = $modIcono;
require ROOT . '/view/layout/header.php';

if (!Session::puede($modKey, 'leer')) {
    echo '<p style="padding:20px"><strong>Acceso restringido.</strong> Tu rol (' . htmlspecialchars(Session::getRol()) . ') no tiene permiso para ver esta sección.</p>';
} else {
    echo '<div style="padding:20px">';
    echo '<h3>' . htmlspecialchars($modLabel) . '</h3>';
    echo '<p>Usuario: <strong>' . htmlspecialchars(Session::getNombre()) . '</strong> — Rol: <strong>' . htmlspecialchars(Session::getRol()) . '</strong></p>';
    echo '<br>';
    foreach (['leer', 'crear', 'editar', 'eliminar'] as $accion) {
        echo '<p>' . ucfirst($accion) . ': ' . (Session::puede($modKey, $accion) ? '✓' : '✗') . '</p>';
    }
    echo '</div>';
}

require ROOT . '/view/layout/footer.php';
