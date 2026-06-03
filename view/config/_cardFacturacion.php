<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-file-invoice"></i> Facturación e IVA</div>
  </div>
  <div class="card-body">
    <form onsubmit="cfgFormAjax(event,'guardar-facturacion')">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-grid form-grid-2">
        <div class="form-group">
          <label>IVA (%)</label>
          <input class="form-control" name="Iva" type="number"
                 min="0" max="100" step="0.01"
                 value="<?= htmlspecialchars($cfg['Iva'] ?? '13') ?>">
        </div>
        <div class="form-group">
          <label>Prefijo de Factura</label>
          <input class="form-control" name="PrefijoFactura" required
                 value="<?= htmlspecialchars($cfg['PrefijoFactura'] ?? 'F-001') ?>">
        </div>
        <div class="form-group full">
          <label>Secuencial Actual</label>
          <input class="form-control" name="SecuencialFactura" type="number" min="1" required
                 value="<?= htmlspecialchars($cfg['SecuencialFactura'] ?? '1') ?>">
          <small style="color:var(--text-3);font-size:11px">
            Próxima factura: <?= htmlspecialchars(($cfg['PrefijoFactura'] ?? 'F-001') . str_pad($cfg['SecuencialFactura'] ?? '1', 4, '0', STR_PAD_LEFT)) ?>
          </small>
        </div>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Guardar Facturación
      </button>
    </form>
  </div>
</div>
