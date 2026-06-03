<!DOCTYPE html>
<html lang="es">
<?php
$_cfg         = Session::getConfig();
$_negNombre   = htmlspecialchars($_cfg['Nombre']     ?? 'ElectroShop');
$_negLogo     = $_cfg['LogoImagen'] ?? null;
?>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= Session::getCsrfToken() ?>" />
  <title><?= $_negNombre ?> POS — <?= htmlspecialchars($paginaTitulo ?? 'Sistema') ?></title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
</head>
<body>

<?php
$modActual = $_GET['mod'] ?? 'dashboard';

$nav = [
    'Principal' => [
        ['mod' => 'dashboard',  'icon' => 'fa-chart-pie',      'label' => 'Dashboard'],
        ['mod' => 'pos',        'icon' => 'fa-cash-register',  'label' => 'Punto de Venta', 'badge' => 'POS'],
        ['mod' => 'caja',       'icon' => 'fa-vault',          'label' => 'Corte de Caja'],
    ],
    'Inventario' => [
        ['mod' => 'products',   'icon' => 'fa-boxes-stacked',  'label' => 'Productos'],
        ['mod' => 'inventory',  'icon' => 'fa-warehouse',      'label' => 'Inventario'],
        ['mod' => 'categories', 'icon' => 'fa-tags',           'label' => 'Categorías'],
    ],
    'Gestión' => [
        ['mod' => 'workers',    'icon' => 'fa-user-tie',       'label' => 'Trabajadores'],
        ['mod' => 'customers',  'icon' => 'fa-users',          'label' => 'Clientes'],
        ['mod' => 'suppliers',  'icon' => 'fa-truck',          'label' => 'Proveedores'],
        ['mod' => 'purchases',  'icon' => 'fa-cart-flatbed',   'label' => 'Órdenes de Compra'],
        ['mod' => 'returns',    'icon' => 'fa-rotate-left',    'label' => 'Devoluciones'],
    ],
    'Análisis' => [
        ['mod' => 'sales',      'icon' => 'fa-receipt',        'label' => 'Historial Ventas'],
        ['mod' => 'reports',    'icon' => 'fa-chart-bar',      'label' => 'Reportes'],
        ['mod' => 'quotations', 'icon' => 'fa-file-invoice',   'label' => 'Cotizaciones'],
        ['mod' => 'pendientes', 'icon' => 'fa-piggy-bank',     'label' => 'Pendientes'],
    ],
    'Sistema' => [
        ['mod' => 'roles',      'icon' => 'fa-shield-halved',  'label' => 'Roles y Permisos'],
        ['mod' => 'config',     'icon' => 'fa-gear',           'label' => 'Configuración'],
    ],
];
?>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <div class="logo-icon">
        <?php if ($_negLogo): ?>
          <img src="<?= $_negLogo ?>" alt="Logo"
               style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
        <?php else: ?>
          <i class="fas fa-microchip"></i>
        <?php endif; ?>
      </div>
      <div class="logo-text">
        <span class="brand-name"><?= $_negNombre ?></span>
        <span class="brand-sub">POS System v2.0</span>
      </div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php foreach ($nav as $grupo => $items): ?>
      <?php
        $itemsVisibles = array_filter($items, fn($item) =>
            Session::puede($item['mod'])
        );
      ?>
      <?php if ($itemsVisibles): ?>
        <div class="nav-group-label"><?= $grupo ?></div>
        <?php foreach ($itemsVisibles as $item): ?>
          <a class="nav-item <?= $modActual === $item['mod'] ? 'active' : '' ?>"
             href="<?= url($item['mod']) ?>">
            <i class="fas <?= $item['icon'] ?>"></i>
            <span><?= $item['label'] ?></span>
            <?php if (!empty($item['badge'])): ?>
              <span class="nav-badge"><?= $item['badge'] ?></span>
            <?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"
           style="background:<?= Session::getColor() ?>">
        <?= Session::getAvatar() ?>
      </div>
      <div class="sidebar-user-info">
        <span class="sidebar-user-name"><?= htmlspecialchars(Session::getNombre()) ?></span>
        <span class="sidebar-user-role"><?= htmlspecialchars(Session::getRol()) ?></span>
      </div>
      <a href="<?= htmlspecialchars(url('auth', 'logout') . '&_csrf=' . Session::getCsrfToken()) ?>"
         class="sidebar-logout" title="Cerrar sesión"
         onclick="return confirmarLogout();">
        <i class="fas fa-right-from-bracket"></i>
      </a>
    </div>
  </div>
</aside>

<!-- ===== MAIN WRAPPER ===== -->
<div class="main-wrapper" id="mainWrapper">

  <!-- TOP BAR -->
  <header class="topbar">
    <div class="topbar-left">
      <button class="btn-toggle-sidebar" id="btnToggleSidebar">
        <i class="fas fa-bars"></i>
      </button>
      <div class="breadcrumb">
        <i class="fas <?= htmlspecialchars($paginaIcono ?? 'fa-circle') ?>"></i>
        <span><?= htmlspecialchars($paginaTitulo ?? '') ?></span>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date">
        <i class="fas fa-calendar-days"></i>
        <span id="topbarDate"></span>
      </div>
      <div class="topbar-time">
        <i class="fas fa-clock"></i>
        <span id="topbarTime"></span>
      </div>
      <div class="topbar-profile" onclick="confirmarLogout()" title="Cerrar sesión"
           style="cursor:pointer">
        <div class="topbar-avatar"
             style="background:<?= Session::getColor() ?>">
          <?= Session::getAvatar() ?>
        </div>
        <span class="topbar-username"><?= htmlspecialchars(Session::getNombre()) ?></span>
        <i class="fas fa-chevron-down"></i>
      </div>
    </div>
  </header>

  <!-- CONTENT AREA -->
  <main class="content-area" id="contentArea">
