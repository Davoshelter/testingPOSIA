<?php
if (!Session::puede('inventory', 'leer')) {
    require ROOT . '/view/layout/header.php';
    echo '<p style="padding:20px">Acceso restringido — ' . htmlspecialchars(Session::getRol()) . '</p>';
    require ROOT . '/view/layout/footer.php';
    exit;
}

require_once ROOT . '/model/services/InventarioService.php';
require_once ROOT . '/model/services/ProductoService.php';

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $paginaTitulo = 'Gestión de Inventario';
        $paginaIcono  = 'fa-warehouse';
        
        $tab = $_GET['tab'] ?? 'stock';
        
        // Obtener resumen para las 4 tarjetas
        $resumen = InventarioService::obtenerResumen();
        
        // Productos simples (siempre útiles para modales de ajuste)
        $productosSimples = ProductoService::listarSimples();
        
        require_once ROOT . '/model/services/CategoriaService.php';
        require_once ROOT . '/model/services/ProveedorService.php';
        
        // Inicializar variables según pestaña
        $productos = [];
        $categorias = [];
        $bajoStock = [];
        $outStock = [];
        $lowStock = [];
        $movimientosPaginados = [];
        
        if ($tab === 'stock') {
            $cat = isset($_GET['cat']) ? $_GET['cat'] : 'all';
            $buscar = $_GET['buscar'] ?? '';
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $sortDesc = isset($_GET['sortDesc']) ? (bool)$_GET['sortDesc'] : false;
            
            $idCategoria = ($cat === 'all') ? 0 : (int)$cat;
            $productos = ProductoService::listar($buscar, $idCategoria, 'activo', $page, 12, $sortDesc);
            $categorias = CategoriaService::listar();
        } elseif ($tab === 'alerts') {
            $bajoStock = InventarioService::listarBajoStock();
            foreach ($bajoStock as $bs) {
                if ($bs['Stock'] <= 0) {
                    $outStock[] = $bs;
                } else {
                    $lowStock[] = $bs;
                }
            }
        } elseif ($tab === 'movements') {
            $tipo = $_GET['tipo'] ?? 'all';
            $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
            $idProducto = isset($_GET['idProd']) ? (int)$_GET['idProd'] : 0;
            
            $movimientosPaginados = InventarioService::listarMovimientos($idProducto, $tipo, $page, 15);
        }
        
        // Proveedores para el modal de Entrada (sin límite estricto para el dropdown)
        $proveedoresRes = ProveedorService::listar('', 1, 500, false);
        $proveedores = $proveedoresRes['items'] ?? [];
        
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/inventory/frmInventory.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'registrar-ajuste':
        if (!Session::puede('inventory', 'editar') && !Session::puede('inventory', 'crear')) {
            jsonFail('Sin permiso', 403);
        }
        verificarCsrfPost();
        try {
            $idProducto = $_POST['idProducto'] ?? 0;
            $cantidad = $_POST['cantidad'] ?? 0;
            $tipo = $_POST['tipo'] ?? '';
            $motivo = $_POST['motivo'] ?? '';
            $idTrabajador = Session::getId();
            $idProveedor = !empty($_POST['idProveedor']) ? (int)$_POST['idProveedor'] : null;

            InventarioService::registrarAjuste($idProducto, $cantidad, $tipo, $motivo, $idTrabajador, $idProveedor);
            jsonOk('Movimiento registrado con éxito');
        } catch (Exception $e) {
            jsonFail($e->getMessage(), 400);
        }
        break;

    default:
        header('Location: ' . url('inventory'));
        exit;
}
