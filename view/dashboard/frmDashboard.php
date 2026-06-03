<?php
$modulos = [
    'dashboard'  => ['label' => 'Dashboard',          'icon' => 'fa-chart-pie'],
    'pos'        => ['label' => 'Punto de Venta',      'icon' => 'fa-cash-register'],
    'caja'       => ['label' => 'Corte de Caja',       'icon' => 'fa-vault'],
    'products'   => ['label' => 'Productos',           'icon' => 'fa-boxes-stacked'],
    'inventory'  => ['label' => 'Inventario',          'icon' => 'fa-warehouse'],
    'categories' => ['label' => 'Categorías',          'icon' => 'fa-tags'],
    'workers'    => ['label' => 'Trabajadores',        'icon' => 'fa-user-tie'],
    'customers'  => ['label' => 'Clientes',            'icon' => 'fa-users'],
    'suppliers'  => ['label' => 'Proveedores',         'icon' => 'fa-truck'],
    'purchases'  => ['label' => 'Órdenes de Compra',   'icon' => 'fa-cart-flatbed'],
    'returns'    => ['label' => 'Devoluciones',        'icon' => 'fa-rotate-left'],
    'sales'      => ['label' => 'Historial Ventas',    'icon' => 'fa-receipt'],
    'reports'    => ['label' => 'Reportes',            'icon' => 'fa-chart-bar'],
    'quotations' => ['label' => 'Cotizaciones',        'icon' => 'fa-file-invoice'],
    'pendientes' => ['label' => 'Pendientes',          'icon' => 'fa-piggy-bank'],
    'roles'      => ['label' => 'Roles y Permisos',    'icon' => 'fa-shield-halved'],
    'config'     => ['label' => 'Configuración',       'icon' => 'fa-gear'],
];
$acciones = ['leer', 'crear', 'editar', 'eliminar'];
?>

<div class="page-header">
  <div class="page-title">
    <h2>Dashboard</h2>
    <p>Bienvenido, <strong><?= htmlspecialchars(Session::getNombre()) ?></strong></p>
  </div>
</div>

<!-- Tarjeta de usuario -->
<div class="card" style="margin-bottom:20px">
  <div class="card-body">
    <div style="display:flex;align-items:center;gap:14px">
      <div style="width:52px;height:52px;border-radius:50%;flex-shrink:0;
                  background:<?= htmlspecialchars(Session::getColor()) ?>;color:#fff;
                  font-size:18px;font-weight:800;display:flex;align-items:center;justify-content:center">
        <?= htmlspecialchars(Session::getAvatar()) ?>
      </div>
      <div>
        <div style="font-size:16px;font-weight:800"><?= htmlspecialchars(Session::getNombre()) ?></div>
        <div style="font-size:12px;color:var(--text-2)"><?= htmlspecialchars(Session::getRol()) ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Mapa de permisos por módulo -->
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-shield-halved"></i> Accesos de tu rol</div>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:10px">
      <?php foreach ($modulos as $clave => $info):
        $puedeLeer = Session::puede($clave, 'leer');
      ?>
      <div style="border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;
                  opacity:<?= $puedeLeer ? '1' : '.45' ?>">
        <div style="display:flex;align-items:center;gap:8px;padding:8px 12px;
                    background:<?= $puedeLeer ? 'var(--primary-l)' : 'var(--bg-2)' ?>;
                    font-size:13px;font-weight:700;
                    color:<?= $puedeLeer ? 'var(--primary)' : 'var(--text-3)' ?>">
          <i class="fas <?= $info['icon'] ?>"></i>
          <?= htmlspecialchars($info['label']) ?>
          <?php if (!$puedeLeer): ?>
            <span style="margin-left:auto;font-size:11px"><i class="fas fa-lock"></i> Sin acceso</span>
          <?php endif; ?>
        </div>
        <?php if ($puedeLeer): ?>
        <div style="display:flex;gap:4px;padding:7px 10px;flex-wrap:wrap">
          <?php foreach ($acciones as $a):
            $ok = Session::puede($clave, $a);
          ?>
          <span style="font-size:11px;padding:2px 8px;border-radius:99px;font-weight:600;
                       background:<?= $ok ? 'var(--secondary-l)' : 'var(--bg-2)' ?>;
                       color:<?= $ok ? 'var(--secondary-d)' : 'var(--text-3)' ?>">
            <?= ucfirst($a) ?>
          </span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
