<?php
if (!Session::puede('categories', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

require_once ROOT . '/model/services/CategoriaService.php';
require_once ROOT . '/model/services/ProductoService.php';

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Categorías';
        $paginaIcono  = 'fa-tags';
        
        $categorias = CategoriaService::listar();
        
        $catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $sortDesc = isset($_GET['sortDesc']) && $_GET['sortDesc'] === 'true' ? true : false;
        
        // Cargar productos de la categoría seleccionada (o todos si no hay seleccionada)
        $productosCategoria = ProductoService::listar('', $catId, 'activo', $page, 10, $sortDesc);
        
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/categories/frmCategories.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('categories', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $resultado = CategoriaService::guardar($_POST);
            jsonOk('Categoría guardada correctamente', $resultado);
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    case 'eliminar':
        if (!Session::puede('categories', 'eliminar')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID inválido");
            CategoriaService::eliminar($id);
            jsonOk('Categoría eliminada correctamente');
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    default:
        header('Location: ' . url('categories'));
        exit;
}
