<?php
$logoRuta = $cfg['LogoImagen'] ?? null;
$logoUrl  = $logoRuta ? BASE_URL . 'view/' . $logoRuta : null;
$inicial  = mb_strtoupper(mb_substr($cfg['Nombre'] ?? 'E', 0, 1));
?>
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-image"></i> Logo del Negocio</div>
  </div>
  <div class="card-body">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:14px">
      <div id="cfgLogoPreview" style="width:72px;height:72px;border-radius:14px;background:var(--primary);color:#fff;
           font-size:26px;font-weight:800;display:flex;align-items:center;justify-content:center;
           overflow:hidden;flex-shrink:0">
        <?php if ($logoUrl): ?>
          <img id="cfgLogoImg" src="<?= htmlspecialchars($logoUrl) ?>"
               style="width:100%;height:100%;object-fit:cover" alt="Logo">
        <?php else: ?>
          <?= $inicial ?>
        <?php endif; ?>
      </div>
      <div>
        <div style="font-weight:600;font-size:13px;margin-bottom:4px">Logo actual</div>
        <div style="font-size:12px;color:var(--text-3)">Aparece en recibos, cotizaciones y PDF</div>
      </div>
    </div>

    <input type="file" id="cfgLogoInput" accept="image/*"
           style="display:none" onchange="cfgLogoAbrir(this)">

    <div style="display:flex;gap:8px">
      <button type="button" class="btn btn-primary"
              onclick="document.getElementById('cfgLogoInput').click()">
        <i class="fas fa-upload"></i> Subir Logo
      </button>
      <button type="button" id="cfgLogoBtnQuitar" class="btn btn-outline-danger"
              onclick="cfgLogoQuitar()"
              style="display:<?= $logoUrl ? '' : 'none' ?>">
        <i class="fas fa-trash"></i> Quitar
      </button>
    </div>
    <div style="margin-top:8px;font-size:11px;color:var(--text-3)">
      PNG, JPG, WebP — máx. 2 MB. La imagen se guarda en el servidor.
    </div>
  </div>
</div>
