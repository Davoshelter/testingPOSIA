<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-lock"></i> Seguridad de la Cuenta</div>
  </div>
  <div class="card-body" style="display:flex;flex-direction:column;gap:20px">

    <!-- Cambiar correo -->
    <div>
      <p style="font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">
        Cambiar correo electrónico
      </p>
      <form onsubmit="cfgFormAjax(event,'cambiar-email')">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form-group">
          <label>Contraseña actual</label>
          <input class="form-control" type="password" name="password_actual" required autocomplete="current-password">
        </div>
        <div class="form-group">
          <label>Nuevo correo</label>
          <input class="form-control" type="email" name="nuevo_email" required
                 placeholder="nuevo@correo.com"
                 placeholder="nuevo@correo.com">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">
          <i class="fas fa-envelope"></i> Actualizar Correo
        </button>
      </form>
    </div>

    <hr style="border:none;border-top:1px solid var(--border);margin:0">

    <!-- Cambiar contraseña -->
    <div>
      <p style="font-size:12px;font-weight:700;color:var(--text-2);margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px">
        Cambiar contraseña
      </p>
      <form onsubmit="cfgCambiarPassword(event)">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div class="form-group">
          <label>Contraseña actual</label>
          <input class="form-control" type="password" name="password_actual" required autocomplete="current-password">
        </div>
        <div class="form-group">
          <label>Nueva contraseña</label>
          <input class="form-control" type="password" name="nueva_password" required
                 minlength="6" autocomplete="new-password">
        </div>
        <div class="form-group">
          <label>Confirmar nueva contraseña</label>
          <input class="form-control" type="password" name="confirmar_password" required
                 minlength="6" autocomplete="new-password">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%">
          <i class="fas fa-key"></i> Actualizar Contraseña
        </button>
      </form>
    </div>

  </div>
</div>
