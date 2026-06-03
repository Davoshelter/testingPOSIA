<?php
$cfg  = $config;
$csrf = Session::getCsrfToken();
$logoUrl = !empty($cfg['LogoImagen']) ? BASE_URL . 'view/' . $cfg['LogoImagen'] : '';
$cfgJs   = json_encode([
    'nombre'       => $cfg['Nombre']        ?? '',
    'razonSocial'  => $cfg['RazonSocial']   ?? '',
    'ruc'          => $cfg['Ruc']           ?? '',
    'direccion'    => $cfg['Direccion']     ?? '',
    'ciudad'       => $cfg['Ciudad']        ?? '',
    'pais'         => $cfg['Pais']          ?? '',
    'telefono'     => $cfg['Telefono']      ?? '',
    'email'        => $cfg['Email']         ?? '',
    'sitioWeb'     => $cfg['SitioWeb']      ?? '',
    'iva'          => (float)($cfg['Iva']         ?? 13),
    'simbolo'      => $cfg['SimboloMoneda'] ?? 'Bs.',
    'tipoCambio'   => (float)($cfg['TipoCambio']  ?? 9.35),
    'msgRecibo'    => $cfg['MensajeRecibo'] ?? '',
    'pieFactura'   => $cfg['PieFactura']    ?? '',
    'logoUrl'      => $logoUrl,
    'inicial'      => mb_strtoupper(mb_substr($cfg['Nombre'] ?? 'E', 0, 1)),
    'tplRecibo'    => $cfg['PlantillaRecibo']      ?? 'T1',
    'tplCotizacion'=> $cfg['PlantillaCotizacion']  ?? 'T1',
], JSON_UNESCAPED_UNICODE);
?>
<div id="configPage"
     data-url="<?= htmlspecialchars(url('config')) ?>"
     data-csrf="<?= htmlspecialchars($csrf) ?>"
     data-config="<?= htmlspecialchars($cfgJs) ?>">

  <div class="page-header">
    <div class="page-title">
      <h2>Configuración del Sistema</h2>
      <p>Ajusta los parámetros generales de tu negocio</p>
    </div>
  </div>

  <div class="form-grid form-grid-2" style="gap:20px">

    <div style="display:flex;flex-direction:column;gap:20px">
      <?php require __DIR__ . '/_cardNegocio.php'; ?>
      <?php require __DIR__ . '/_cardSeguridad.php'; ?>
    </div>

    <div style="display:flex;flex-direction:column;gap:20px">
      <?php require __DIR__ . '/_cardLogo.php'; ?>
      <?php require __DIR__ . '/_cardDivisa.php'; ?>
      <?php require __DIR__ . '/_cardFacturacion.php'; ?>
      <?php require __DIR__ . '/_cardMensajes.php'; ?>
      <?php require __DIR__ . '/_cardWhatsapp.php'; ?>
      <?php require __DIR__ . '/_cardMetodosPago.php'; ?>
      <?php require __DIR__ . '/_cardPlantillaRecibo.php'; ?>
      <?php require __DIR__ . '/_cardPlantillaCotizacion.php'; ?>
    </div>

  </div><!-- /form-grid -->

</div>

<!-- Vista Previa del Negocio — fuera del grid, ancho completo -->
<div class="card" style="margin-top:20px">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-id-card"></i> Vista Previa del Negocio</div>
  </div>
  <div class="card-body">
    <div style="max-width:400px;margin:0 auto;border:1px solid var(--border);border-radius:var(--radius);padding:20px;text-align:center">
      <div style="width:60px;height:60px;border-radius:50%;background:var(--primary);color:#fff;
                  font-size:24px;font-weight:800;display:flex;align-items:center;justify-content:center;
                  margin:0 auto 12px;overflow:hidden">
        <?php if ($logoUrl): ?>
          <img src="<?= htmlspecialchars($logoUrl) ?>" style="width:100%;height:100%;object-fit:cover" alt="Logo">
        <?php else: ?>
          <?= mb_strtoupper(mb_substr($cfg['Nombre'] ?? 'E', 0, 1)) ?>
        <?php endif; ?>
      </div>
      <h3 style="font-size:18px;font-weight:800;margin-bottom:2px"><?= htmlspecialchars($cfg['Nombre'] ?? '') ?></h3>
      <p style="font-size:12px;color:var(--text-2);margin-bottom:4px"><?= htmlspecialchars($cfg['RazonSocial'] ?? '') ?></p>
      <p style="font-size:11px;color:var(--text-3)">RUC: <?= htmlspecialchars($cfg['Ruc'] ?? '') ?></p>
      <hr style="border:none;border-top:1px solid var(--border);margin:10px 0">
      <p style="font-size:12px;color:var(--text-2)">
        <?= htmlspecialchars($cfg['Direccion'] ?? '') ?><br>
        <?= htmlspecialchars($cfg['Ciudad'] ?? '') ?> · <?= htmlspecialchars($cfg['Pais'] ?? '') ?>
      </p>
      <p style="font-size:12px;color:var(--text-2);margin-top:4px">
        <?= htmlspecialchars($cfg['Telefono'] ?? '') ?>
        <?php if (!empty($cfg['Email'])): ?> · <?= htmlspecialchars($cfg['Email']) ?><?php endif; ?>
      </p>
      <?php if (!empty($cfg['MensajeRecibo'])): ?>
        <hr style="border:none;border-top:1px solid var(--border);margin:10px 0">
        <p style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($cfg['MensajeRecibo']) ?></p>
      <?php endif; ?>
    </div>
  </div>
</div>
