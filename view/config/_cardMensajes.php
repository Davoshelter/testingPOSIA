<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-receipt"></i> Mensajes de Recibo</div>
  </div>
  <div class="card-body">
    <form onsubmit="cfgFormAjax(event,'guardar-mensajes-recibo')">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label>Mensaje de Agradecimiento (recibo)</label>
        <textarea class="form-control" name="MensajeRecibo" rows="2"><?= htmlspecialchars($cfg['MensajeRecibo'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label>Pie de Factura</label>
        <textarea class="form-control" name="PieFactura" rows="2"><?= htmlspecialchars($cfg['PieFactura'] ?? '') ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Guardar Mensajes
      </button>
    </form>
  </div>
</div>
