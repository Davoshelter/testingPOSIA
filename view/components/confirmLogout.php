<?php
$_logoutUrl = url('auth', 'logout') . '&_csrf=' . Session::getCsrfToken();
?>
<div class="confirm-overlay" id="confirmLogoutOverlay"
     data-url="<?= htmlspecialchars($_logoutUrl) ?>"
     onclick="if(event.target===this)cerrarConfirmLogout()">
  <div class="confirm-box">
    <div class="confirm-icon"><i class="fas fa-right-from-bracket"></i></div>
    <h4>Cerrar sesión</h4>
    <p>¿Deseas cerrar la sesión de <strong><?= htmlspecialchars(Session::getNombre()) ?></strong>?</p>
    <div class="confirm-btns">
      <button class="btn btn-secondary" onclick="cerrarConfirmLogout()">Cancelar</button>
      <button class="btn btn-danger"    onclick="confirmarLogoutOk()">Cerrar sesión</button>
    </div>
  </div>
</div>
