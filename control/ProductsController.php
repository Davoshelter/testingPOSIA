<?php
if (!Session::puede('products', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

require_once ROOT . '/model/services/ProductoService.php';
require_once ROOT . '/model/services/CategoriaService.php';
require_once ROOT . '/model/services/ProveedorService.php';

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Gestión de Productos';
        $paginaIcono  = 'fa-boxes-stacked';

        $buscar = $_GET['buscar'] ?? '';
        $catId = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
        $estado = $_GET['status'] ?? 'activo';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $sortDesc = isset($_GET['sortDesc']) && $_GET['sortDesc'] === 'true' ? true : false;

        $datosPaginados = ProductoService::listar($buscar, $catId, $estado, $page, 12, $sortDesc);
        $categorias = CategoriaService::listar();
        $proveedores = ProveedorService::listar();
        
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/products/frmProducts.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        if (!Session::puede('products', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $archivo = isset($_FILES['imagenFile']) && $_FILES['imagenFile']['error'] !== UPLOAD_ERR_NO_FILE 
                       ? $_FILES['imagenFile'] 
                       : null;
            $resultado = ProductoService::guardar($_POST, $archivo);
            jsonOk('Producto guardado correctamente', $resultado);
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    case 'eliminar':
        if (!Session::puede('products', 'eliminar')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID inválido");
            ProductoService::eliminar($id);
            jsonOk('Producto eliminado correctamente');
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    default:
        header('Location: ' . url('products'));
        exit;
}
