<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-wallet"></i> Métodos de Pago</div>
  </div>
  <div class="card-body" style="padding-bottom:4px">
    <?php foreach ($metodos as $mp):
      $activo = (bool)$mp['Activo'];
    ?>
    <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border)">
      <i class="fas <?= htmlspecialchars($mp['Icono'] ?? 'fa-money-bill') ?>"
         style="width:18px;text-align:center;color:var(--primary);font-size:15px"></i>

      <div style="flex:1;min-width:0">
        <div style="font-weight:600;font-size:13px"><?= htmlspecialchars($mp['Nombre']) ?></div>
        <?php if (!empty($mp['Banco'])): ?>
          <div style="font-size:11px;color:var(--text-3);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
            <?= htmlspecialchars($mp['Banco']) ?>
          </div>
        <?php endif; ?>
      </div>

      <label style="display:flex;align-items:center;gap:5px;font-size:12px;cursor:pointer;flex-shrink:0">
        <input type="checkbox" <?= $activo ? 'checked' : '' ?>
               onchange="cfgMetodoToggle(<?= (int)$mp['Id'] ?>, this.checked, this)"
               style="width:14px;height:14px">
        <span style="color:<?= $activo ? 'var(--secondary)' : 'var(--text-3)' ?>">
          <?= $activo ? 'Activo' : 'Inactivo' ?>
        </span>
      </label>

      <button class="btn btn-sm btn-secondary" title="Editar"
              data-metodo='<?= htmlspecialchars(json_encode($mp), ENT_QUOTES) ?>'
              onclick="cfgAbrirModalMetodo(this)">
        <i class="fas fa-pen"></i>
      </button>
    </div>
    <?php endforeach; ?>
  </div>
</div>
