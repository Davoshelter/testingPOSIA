<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-store"></i> Información del Negocio</div>
  </div>
  <div class="card-body">
    <form onsubmit="cfgFormAjax(event,'guardar-negocio')">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">

      <div class="form-group">
        <label>Nombre del Negocio *</label>
        <input class="form-control" name="Nombre"
               value="<?= htmlspecialchars($cfg['Nombre'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label>Razón Social</label>
        <input class="form-control" name="RazonSocial"
               value="<?= htmlspecialchars($cfg['RazonSocial'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>RUC / Identificación Fiscal</label>
        <input class="form-control" name="Ruc"
               value="<?= htmlspecialchars($cfg['Ruc'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Dirección</label>
        <input class="form-control" name="Direccion"
               value="<?= htmlspecialchars($cfg['Direccion'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Ciudad / Provincia</label>
        <input class="form-control" name="Ciudad"
               value="<?= htmlspecialchars($cfg['Ciudad'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>País</label>
        <input class="form-control" name="Pais"
               value="<?= htmlspecialchars($cfg['Pais'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Teléfono Fijo</label>
        <input class="form-control" name="Telefono"
               value="<?= htmlspecialchars($cfg['Telefono'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Celular / Móvil</label>
        <input class="form-control" name="Celular"
               value="<?= htmlspecialchars($cfg['Celular'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Correo Electrónico</label>
        <input class="form-control" type="email" name="Email"
               value="<?= htmlspecialchars($cfg['Email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Sitio Web</label>
        <input class="form-control" name="SitioWeb"
               value="<?= htmlspecialchars($cfg['SitioWeb'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label>Régimen Tributario</label>
        <input class="form-control" name="RegimenTributario"
               value="<?= htmlspecialchars($cfg['RegimenTributario'] ?? '') ?>">
      </div>

      <button type="submit" class="btn btn-primary" style="width:100%">
        <i class="fas fa-save"></i> Guardar Información
      </button>
    </form>
  </div>
</div>
