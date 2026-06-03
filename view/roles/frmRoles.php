<?php
$csrf = Session::getCsrfToken();

// Serializar roles con permisos para JS
$rolesJs = [];
foreach ($rolesConPermisos as $r) {
    $rolesJs[] = [
        'id'               => (int)$r['Id'],
        'nombre'           => $r['Nombre'],
        'descripcion'      => $r['Descripcion'] ?? '',
        'color'            => $r['Color'],
        'esSistema'        => (bool)$r['EsSistema'],
        'cantTrabajadores' => (int)$r['CantTrabajadores'],
        'totalPermisos'    => (int)$r['TotalPermisos'],
        'permisos'         => $r['permisos'],
    ];
}

$modulosJs = array_map(fn($m) => [
    'id'     => (int)$m['Id'],
    'clave'  => $m['Clave'],
    'nombre' => $m['Nombre'],
], $modulos);

// Agrupar trabajadores activos por rol
$workersByRol = [];
foreach ($workers as $w) {
    $workersByRol[$w['IdRol']][] = $w;
}
?>
<div id="rolesPage"
     data-url="<?= htmlspecialchars(url('roles')) ?>"
     data-csrf="<?= htmlspecialchars($csrf) ?>"
     data-roles="<?= htmlspecialchars(json_encode($rolesJs, JSON_UNESCAPED_UNICODE)) ?>"
     data-modulos="<?= htmlspecialchars(json_encode($modulosJs, JSON_UNESCAPED_UNICODE)) ?>">

  <div class="page-header">
    <div class="page-title">
      <h2>Roles y Permisos</h2>
      <p>Gestiona el control de acceso por rol de usuario</p>
    </div>
    <?php if (Session::puede('roles', 'crear')): ?>
    <div class="page-actions">
      <button class="btn btn-primary" onclick="rolesMostrarFormulario(null)">
        <i class="fas fa-plus"></i> Nuevo Rol
      </button>
    </div>
    <?php endif; ?>
  </div>

  <!-- Tabla de roles -->
  <div class="card" style="margin-bottom:20px">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-shield-halved"></i> Roles del Sistema</div>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table mobile-cards">
          <thead>
            <tr>
              <th>Rol</th>
              <th>ID</th>
              <th>Asignados</th>
              <th>Permisos</th>
              <th>Tipo</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rolesConPermisos as $rol):
              $id          = (int)$rol['Id'];
              $nombre      = htmlspecialchars($rol['Nombre']);
              $descripcion = htmlspecialchars($rol['Descripcion'] ?? '');
              $color       = htmlspecialchars($rol['Color']);
              $esSistema   = (bool)$rol['EsSistema'];
              $cantTrab    = (int)$rol['CantTrabajadores'];
              $totalPerms  = (int)$rol['TotalPermisos'];
              $inicial     = mb_strtoupper(mb_substr($rol['Nombre'], 0, 1));
            ?>
            <tr>
              <td data-label="Rol">
                <div style="display:flex;align-items:center;gap:10px">
                  <div style="width:36px;height:36px;border-radius:50%;
                              background:<?= $color ?>20;color:<?= $color ?>;
                              display:flex;align-items:center;justify-content:center;
                              font-size:14px;font-weight:700;flex-shrink:0">
                    <?= $inicial ?>
                  </div>
                  <div>
                    <div style="font-weight:700"><?= $nombre ?></div>
                    <div style="font-size:11px;color:var(--text-3)"><?= $descripcion ?></div>
                  </div>
                </div>
              </td>
              <td data-label="ID"><span class="badge badge-primary"><?= $id ?></span></td>
              <td data-label="Asignados">
                <?= $cantTrab ?> <?= $cantTrab === 1 ? 'trabajador' : 'trabajadores' ?>
              </td>
              <td data-label="Permisos"><?= $totalPerms ?> permisos activos</td>
              <td data-label="Tipo">
                <?php if ($esSistema): ?>
                  <span class="badge badge-gray">Sistema</span>
                <?php else: ?>
                  <span class="badge badge-success">Personalizado</span>
                <?php endif; ?>
              </td>
              <td data-label="Acciones">
                <div style="display:flex;gap:4px">
                  <button class="btn btn-sm btn-secondary"
                          onclick="rolesVerPermisos(<?= $id ?>)" title="Ver permisos">
                    <i class="fas fa-eye"></i>
                  </button>
                  <?php if (Session::puede('roles', 'editar')): ?>
                  <button class="btn btn-sm btn-primary"
                          onclick="rolesMostrarFormulario(<?= $id ?>)" title="Editar">
                    <i class="fas fa-pen"></i>
                  </button>
                  <?php endif; ?>
                  <?php if (!$esSistema && Session::puede('roles', 'eliminar')): ?>
                  <button class="btn btn-sm btn-outline-danger"
                          onclick="rolesEliminar(<?= $id ?>, <?= htmlspecialchars(json_encode($rol['Nombre'])) ?>)"
                          title="Eliminar">
                    <i class="fas fa-trash"></i>
                  </button>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Trabajadores por Rol -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-user-tie"></i> Trabajadores por Rol</div>
    </div>
    <div class="card-body">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px">
        <?php foreach ($rolesConPermisos as $rol):
          $id    = $rol['Id'];
          $color = $rol['Color'];
          $wList = $workersByRol[$id] ?? [];
        ?>
        <div style="background:var(--bg-2);border-radius:var(--radius);padding:14px;
                    border-left:3px solid <?= htmlspecialchars($color) ?>">
          <div style="font-weight:700;font-size:13px;margin-bottom:8px;
                      color:<?= htmlspecialchars($color) ?>">
            <?= htmlspecialchars($rol['Nombre']) ?>
          </div>
          <?php if (empty($wList)): ?>
            <div style="font-size:12px;color:var(--text-3)">Sin trabajadores</div>
          <?php else: ?>
            <?php foreach ($wList as $w): ?>
            <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;font-size:12px">
              <div style="width:24px;height:24px;border-radius:50%;
                          background:<?= htmlspecialchars($w['ColorAvatar']) ?>;color:#fff;
                          font-size:9px;font-weight:700;display:flex;align-items:center;
                          justify-content:center;flex-shrink:0">
                <?= htmlspecialchars($w['Avatar']) ?>
              </div>
              <?= htmlspecialchars($w['Nombre']) ?>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>
