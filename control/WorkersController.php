<?php
if (!Session::puede('workers', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

require_once ROOT . '/model/services/TrabajadorService.php';

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Trabajadores';
        $paginaIcono  = 'fa-user-tie';
        
        $trabajadores = TrabajadorService::listar();
        
        require ROOT . '/view/layout/header.php';
        echo '<div id="backend-validate" class="card" style="margin:20px; padding:20px;" data-json="' . htmlspecialchars(json_encode($trabajadores)) . '">';
        echo '<h3>Módulo: ' . $paginaTitulo . ' (Backend Operativo)</h3>';
        echo '<p>Datos inyectados exitosamente en la capa lógica.</p></div>';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('workers', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $resultado = TrabajadorService::guardar($_POST);
            jsonOk('Trabajador guardado correctamente', $resultado);
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    case 'eliminar':
        if (!Session::puede('workers', 'eliminar')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID inválido");
            TrabajadorService::eliminar($id);
            jsonOk('Trabajador eliminado correctamente');
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    default:
        header('Location: ' . url('workers'));
        exit;
}
