<?php
ob_start();
define('ROOT', __DIR__);
require ROOT . '/control/Config.php';
require ROOT . '/control/helpers.php';
require ROOT . '/model/Session.php';

Session::iniciar();

// Impedir que el navegador cachee páginas del sistema
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$mod = $_GET['mod'] ?? 'dashboard';

// Módulos públicos (sin sesión requerida)
$publicos = ['auth'];

if (!Session::isLoggedIn() && !in_array($mod, $publicos)) {
    header('Location: ' . url('auth', 'login'));
    exit;
}

// Si ya tiene sesión e intenta ir al login, redirigir al dashboard
// (excepto logout, que siempre debe procesarse)
$op = $_GET['op'] ?? '';
if (Session::isLoggedIn() && $mod === 'auth' && $op !== 'logout') {
    header('Location: ' . url('dashboard'));
    exit;
}

// Front controller
switch ($mod) {
    case 'auth':      require ROOT . '/control/AuthController.php';      break;
    case 'dashboard':  require ROOT . '/control/DashboardController.php';  break;
    case 'config':     require ROOT . '/control/ConfigController.php';     break;
    case 'roles':      require ROOT . '/control/RolesController.php';      break;
    case 'pos':        require ROOT . '/control/PosController.php';        break;
    case 'caja':       require ROOT . '/control/CajaController.php';       break;
    case 'products':   require ROOT . '/control/ProductsController.php';   break;
    case 'inventory':  require ROOT . '/control/InventoryController.php';  break;
    case 'categories': require ROOT . '/control/CategoriesController.php'; break;
    case 'workers':    require ROOT . '/control/WorkersController.php';    break;
    case 'customers':  require ROOT . '/control/CustomersController.php';  break;
    case 'suppliers':  require ROOT . '/control/SuppliersController.php';  break;
    case 'purchases':  require ROOT . '/control/PurchasesController.php';  break;
    case 'returns':    require ROOT . '/control/ReturnsController.php';    break;
    case 'sales':      require ROOT . '/control/SalesController.php';      break;
    case 'reports':    require ROOT . '/control/ReportsController.php';    break;
    case 'quotations': require ROOT . '/control/QuotationsController.php'; break;
    case 'pendientes': require ROOT . '/control/PendientesController.php'; break;

    default:
        http_response_code(404);
        echo '<p style="font-family:sans-serif;padding:2rem">Módulo <strong>' .
             htmlspecialchars($mod) . '</strong> no encontrado.</p>';
}
