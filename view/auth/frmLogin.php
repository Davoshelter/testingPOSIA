<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ElectroShop POS — Iniciar Sesión</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
</head>
<body>

<div class="login-screen">

  <!-- Blobs animados -->
  <div class="login-blob login-blob-1"></div>
  <div class="login-blob login-blob-2"></div>
  <div class="login-blob login-blob-3"></div>

  <?php
  $lNombre = htmlspecialchars($loginConfig['Nombre']     ?? 'ElectroShop');
  $lLogo   = $loginConfig['LogoImagen'] ?? null;
  ?>

  <!-- Panel izquierdo -->
  <div class="login-left">
    <div class="login-brand">
      <div class="login-brand-icon">
        <?php if ($lLogo): ?>
          <img src="<?= $lLogo ?>" alt="Logo"
               style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
        <?php else: ?>
          <i class="fas fa-microchip"></i>
        <?php endif; ?>
      </div>
      <div>
        <div class="login-brand-name"><?= $lNombre ?></div>
        <div class="login-brand-tag">POS System v2.0</div>
      </div>
    </div>

    <div class="login-hero">
      <h1 class="login-headline">Tecnología para<br/>tu negocio <span>tech</span></h1>
      <p class="login-sub">Sistema completo de punto de venta, inventario, cotizaciones y gestión para tu tienda de tecnología.</p>
    </div>

    <div class="login-features">
      <div class="login-feature">
        <div class="lf-icon"><i class="fas fa-cash-register"></i></div>
        <div><strong>Punto de Venta</strong><span>Ventas rápidas con factura PDF</span></div>
      </div>
      <div class="login-feature">
        <div class="lf-icon"><i class="fas fa-file-invoice"></i></div>
        <div><strong>Cotizaciones profesionales</strong><span>PDF con QR de validación</span></div>
      </div>
      <div class="login-feature">
        <div class="lf-icon"><i class="fas fa-chart-bar"></i></div>
        <div><strong>Reportes y análisis</strong><span>Gráficas y exportación PDF/CSV</span></div>
      </div>
      <div class="login-feature">
        <div class="lf-icon"><i class="fas fa-shield-halved"></i></div>
        <div><strong>Roles y permisos</strong><span>Control de acceso granular</span></div>
      </div>
    </div>

    <div class="login-footer-brand">© 2026 ElectroShop POS · Todos los derechos reservados</div>
  </div>

  <!-- Panel derecho -->
  <div class="login-right">
    <div class="login-card">

      <div class="login-card-header">
        <div class="login-card-icon"><i class="fas fa-lock"></i></div>
        <h2>Iniciar Sesión</h2>
        <p>Ingresa tus credenciales para acceder al sistema</p>
      </div>

      <?php if (!empty($loginError)): ?>
      <div class="login-error" style="display:flex">
        <i class="fas fa-circle-xmark"></i>
        <span><?= htmlspecialchars($loginError) ?></span>
      </div>
      <?php endif; ?>

      <form class="login-form" method="POST"
            action="<?= url('auth', 'login') ?>">

        <div class="login-field">
          <label>Correo Electrónico</label>
          <div class="login-input-wrap">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email"
                   placeholder="correo@electroshop.bo"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   required autocomplete="email" />
          </div>
        </div>

        <div class="login-field">
          <label>Contraseña</label>
          <div class="login-input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="inputPassword"
                   placeholder="••••••••"
                   required autocomplete="current-password" />
            <button type="button" class="login-eye" onclick="togglePassword()">
              <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="login-submit">
          <i class="fas fa-right-to-bracket"></i> Entrar al Sistema
        </button>
      </form>

    </div>
  </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('inputPassword');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>
