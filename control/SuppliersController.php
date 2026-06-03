<?php
if (!Session::puede('suppliers', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

require_once ROOT . '/model/services/ProveedorService.php';
require_once ROOT . '/model/services/CategoriaService.php';

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Gestión de Proveedores';
        $paginaIcono  = 'fa-truck';
        
        $buscar = $_GET['buscar'] ?? '';
        $estado = $_GET['status'] ?? 'activo';
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $sortDesc = isset($_GET['sortDesc']) && $_GET['sortDesc'] === 'true' ? true : false;
        
        // Cargar resumen
        $resumen = ProveedorService::obtenerResumen();
        
        // Listar
        $datosPaginados = ProveedorService::listar($buscar, $page, 15, $sortDesc);
        
        // Filtrar estado (PHP-side simple for this case, though DML doesn't support p_Estado for suppliers, so we'll just filter the array here or update SP. Actually, let's filter in PHP for now)
        if ($estado !== 'all') {
            $datosPaginados['items'] = array_filter($datosPaginados['items'], fn($s) => $s['Estado'] === $estado);
        }
        
        $categorias = CategoriaService::listar();
        
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/suppliers/frmSuppliers.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'detalle':
        if (!Session::puede('suppliers', 'leer')) {
            jsonFail('Sin permiso', 403);
        }
        try {
            $id = (int)($_GET['id'] ?? 0);
            $proveedor = ProveedorService::obtenerPorId($id);
            if (!$proveedor) throw new Exception("Proveedor no encontrado");
            
            $productos = ProveedorService::obtenerDetalleProductos($id);
            $movimientos = ProveedorService::obtenerDetalleMovimientos($id);
            
            jsonOk('Detalle obtenido', [
                'proveedor' => $proveedor,
                'productos' => $productos,
                'movimientos' => $movimientos
            ]);
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    case 'guardar':
        if (!Session::puede('suppliers', (int)($_POST['id'] ?? 0) ? 'editar' : 'crear')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $resultado = ProveedorService::guardar($_POST);
            jsonOk('Proveedor guardado correctamente', $resultado);
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    case 'eliminar':
        if (!Session::puede('suppliers', 'eliminar')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new Exception("ID inválido");
            ProveedorService::eliminar($id);
            jsonOk('Proveedor eliminado correctamente');
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    default:
        header('Location: ' . url('suppliers'));
        exit;
}
