<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-dollar-sign"></i> Tipo de Cambio y Moneda</div>
  </div>
  <div class="card-body">
    <form onsubmit="cfgFormAjax(event,'guardar-divisa')">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-grid form-grid-2">
        <div class="form-group">
          <label>Tipo de Cambio (USD → Bs.)</label>
          <input class="form-control" name="TipoCambio" type="number"
                 min="0.01" step="0.0001" required
                 value="<?= htmlspecialchars($cfg['TipoCambio'] ?? '9.3500') ?>">
        </div>
        <div class="form-group">
          <label>Mostrar precios en</label>
          <select class="form-control" name="MonedaVisualizacion">
            <?php
            $opciones = ['Bs.' => 'Bolivianos (Bs.)', 'USD' => 'Dólares (USD)'];
            foreach ($opciones as $val => $label):
                $sel = ($cfg['MonedaVisualizacion'] ?? 'Bs.') === $val ? 'selected' : '';
            ?>
              <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Símbolo de Moneda</label>
          <input class="form-control" name="SimboloMoneda"
                 value="<?= htmlspecialchars($cfg['SimboloMoneda'] ?? 'Bs.') ?>"
                 style="width:70px">
        </div>
        <div class="form-group">
          <label>Moneda Base</label>
          <input class="form-control" value="USD — Dólar Americano" disabled
                 style="background:var(--bg-2);color:var(--text-3)">
        </div>
      </div>

      <div style="background:var(--bg-2);border-radius:var(--radius);padding:10px;
                  font-size:12px;color:var(--text-2);margin-bottom:12px">
        <i class="fas fa-info-circle" style="color:var(--primary)"></i>
        Los precios se almacenan en USD. El tipo de cambio convierte los totales para mostrar al cliente.
        Cada cambio queda registrado en el historial.
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Guardar Tipo de Cambio
      </button>
    </form>
  </div>
</div>
