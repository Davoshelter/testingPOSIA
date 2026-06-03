<?php
$tplActual = $cfg['PlantillaRecibo'] ?? 'T1';

$plantillas = [
  'T1' => [
    'nombre' => 'Clásico',
    'desc'   => 'Header oscuro centrado · doble borde en total',
    'html'   => '<div style="background:#0f172a;color:#fff;border-radius:3px 3px 0 0;padding:4px;text-align:center;font-size:9px;font-weight:800;margin-bottom:3px">ELECTROSHOP<br><span style="font-size:7px;opacity:.6">RUC: 1234567</span></div><div style="display:flex;justify-content:space-between;font-size:7px;color:#64748b;margin-bottom:2px"><span>F-0043</span><span>Ana López</span></div><div style="background:#f1f5f9;display:flex;justify-content:space-between;font-size:7.5px;padding:2px 4px;border-bottom:2px solid #334155"><span style="font-weight:700;color:#475569">PRODUCTO</span><span style="font-weight:700;color:#475569">SUBT.</span></div><div style="background:#f8fafc;display:flex;justify-content:space-between;font-size:7px;padding:2px 4px"><span>Cable HDMI</span><span>Bs.45</span></div><div style="border-top:2px solid #0f172a;border-bottom:2px solid #0f172a;display:flex;justify-content:space-between;font-size:9px;font-weight:900;padding:2px 0;margin-top:3px"><span>TOTAL</span><span>Bs.83</span></div>',
  ],
  'T2' => [
    'nombre' => 'Ejecutivo',
    'desc'   => 'Header split izq/der · 2 tarjetas grises · caja oscura',
    'html'   => '<div style="background:#1e293b;color:#fff;border-radius:3px 3px 0 0;padding:3px 5px;display:flex;justify-content:space-between;align-items:center;margin-bottom:3px"><span style="font-size:9px;font-weight:800">ELECTROSHOP</span><div style="text-align:right;border-left:1px solid rgba(255,255,255,.2);padding-left:4px"><div style="font-size:7px;opacity:.5">FACTURA</div><div style="font-size:9px;font-weight:900">F-0043</div></div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="background:#f8fafc;border-top:2px solid #334155;padding:2px 4px;font-size:7px"><b style="color:#94a3b8">CAJERO</b><br>Ana</div><div style="background:#f8fafc;border-top:2px solid #334155;padding:2px 4px;font-size:7px"><b style="color:#94a3b8">CLIENTE</b><br>Juan</div></div><div style="background:#f8fafc;display:flex;justify-content:space-between;font-size:7px;padding:2px 4px"><span>Cable HDMI</span><span>Bs.45</span></div><div style="background:#1e293b;color:#fff;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL</span><span>Bs.83</span></div>',
  ],
  'T3' => [
    'nombre' => 'Minimalista',
    'desc'   => 'Tipografía grande · sin fondos · total XXL',
    'html'   => '<div style="border-bottom:3px solid #0f172a;padding-bottom:3px;display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:3px"><div style="font-size:10px;font-weight:900">ELECTROSHOP</div><div style="text-align:right"><div style="font-size:7px;color:#94a3b8">FACTURA</div><div style="font-size:11px;font-weight:900;color:#334155">F-0043</div></div></div><div style="font-size:7px;color:#64748b;margin-bottom:3px">Cliente: <b style="color:#0f172a">Juan Pérez</b></div><div style="border-bottom:1px solid #f1f5f9;font-size:7.5px;display:flex;justify-content:space-between;padding-bottom:2px;margin-bottom:2px"><span>Cable HDMI</span><span style="font-weight:600">Bs.45</span></div><div style="border-top:3px solid #0f172a;display:flex;justify-content:space-between;font-size:11px;font-weight:900;padding-top:2px;margin-top:3px"><span>TOTAL</span><span>Bs.83</span></div>',
  ],
  'T4' => [
    'nombre' => 'Institucional',
    'desc'   => '3 columnas de info · tabla con bordes · líneas de firma',
    'html'   => '<div style="background:#1e293b;color:#fff;border-radius:3px 3px 0 0;padding:3px 5px;text-align:center;font-size:9px;font-weight:800;margin-bottom:0">ELECTROSHOP</div><div style="display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid #e2e8f0;border-top:none;font-size:7px;margin-bottom:3px"><div style="padding:2px 3px;border-right:1px solid #e2e8f0"><b style="color:#94a3b8;font-size:6px">FACTURA</b><br><b>F-0043</b></div><div style="padding:2px 3px;border-right:1px solid #e2e8f0"><b style="color:#94a3b8;font-size:6px">CLIENTE</b><br>Juan</div><div style="padding:2px 3px"><b style="color:#94a3b8;font-size:6px">CAJERO</b><br>Ana</div></div><div style="background:#334155;color:#fff;font-size:7.5px;display:flex;justify-content:space-between;padding:2px 4px;border:1px solid #e2e8f0"><span>DESCRIPCIÓN</span><span>SUBT.</span></div><div style="border:1px solid #e2e8f0;border-top:none;display:flex;justify-content:space-between;font-size:7px;padding:2px 4px"><span>Cable HDMI</span><span>Bs.45</span></div><div style="background:#334155;color:#fff;display:flex;justify-content:space-between;font-size:9px;font-weight:800;padding:2px 4px;margin-top:2px"><span>TOTAL</span><span>Bs.83</span></div>',
  ],
  'T5' => [
    'nombre' => 'Formal',
    'desc'   => 'Banda con 3 columnas · cliente destacado · caja oscura',
    'html'   => '<div style="background:#334155;color:#fff;border-radius:3px 3px 0 0;padding:3px 5px;margin-bottom:0"><div style="font-size:9px;font-weight:800;text-align:center">ELECTROSHOP</div><div style="display:grid;grid-template-columns:1fr 1fr 1fr;margin-top:3px;border-top:1px solid rgba(255,255,255,.2);padding-top:2px;font-size:7px;text-align:center"><div><div style="opacity:.5;font-size:6px">FACTURA</div><b>F-0043</b></div><div><div style="opacity:.5;font-size:6px">FECHA</div><span>Hoy</span></div><div><div style="opacity:.5;font-size:6px">CAJERO</div><b>Ana</b></div></div></div><div style="background:#f8fafc;padding:2px 5px;font-size:7px;margin-bottom:2px"><b>Juan Pérez</b></div><div style="background:#334155;color:#fff;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>PRODUCTO</span><span>SUBT.</span></div><div style="background:#f8fafc;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>Cable HDMI</span><span>Bs.45</span></div><div style="background:#334155;color:#fff;border-radius:2px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;padding:2px 4px;margin-top:2px"><span>TOTAL</span><span>Bs.83</span></div>',
  ],
  'T6' => [
    'nombre' => 'Acento Lateral',
    'desc'   => 'Borde izquierdo en header y secciones · total enmarcado',
    'html'   => '<div style="background:#f8fafc;border-left:4px solid #475569;border-bottom:1px solid #e2e8f0;padding:3px 5px;display:flex;justify-content:space-between;align-items:center;margin-bottom:3px"><div style="font-size:9px;font-weight:800">ELECTROSHOP<br><span style="font-size:7px;font-weight:400;color:#64748b">Cochabamba</span></div><div style="text-align:right"><div style="font-size:8px;color:#94a3b8">FACTURA</div><div style="font-size:9px;font-weight:900;color:#334155">F-0043</div></div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="border-left:3px solid #475569;background:#f8fafc;padding:2px 4px;font-size:7px"><b style="color:#94a3b8">CLIENTE</b><br>Juan</div><div style="border-left:3px solid #475569;background:#f8fafc;padding:2px 4px;font-size:7px"><b style="color:#94a3b8">CAJERO</b><br>Ana</div></div><div style="background:#f1f5f9;border-bottom:2px solid #475569;display:flex;justify-content:space-between;font-size:7px;padding:2px 4px"><span style="font-weight:700">PRODUCTO</span><span style="font-weight:700">SUBT.</span></div><div style="background:#f8fafc;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>Cable HDMI</span><span>Bs.45</span></div><div style="border-left:3px solid #475569;padding:2px 4px;margin-top:3px"><div style="border-top:2px solid #334155;display:flex;justify-content:space-between;font-size:9px;font-weight:900;padding-top:2px"><span>TOTAL</span><span>Bs.83</span></div></div>',
  ],
];
?>
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-receipt"></i> Plantilla de Recibo</div>
  </div>
  <div class="card-body">
    <div class="tpl-grid" id="tplGridRecibo">
      <?php foreach ($plantillas as $id => $tpl):
        $activa = $tplActual === $id;
      ?>
      <div class="tpl-card <?= $activa ? 'selected' : '' ?>"
           data-tpl="<?= $id ?>"
           onclick="cfgPreviewPlantilla('recibo','<?= $id ?>')">
        <div class="tpl-preview">
          <div class="tpl-preview-inner"><?= $tpl['html'] ?></div>
        </div>
        <div class="tpl-info">
          <div class="tpl-name"><?= $tpl['nombre'] ?></div>
          <div class="tpl-desc"><?= $tpl['desc'] ?></div>
          <span class="tpl-active-badge" style="display:<?= $activa ? 'inline-block' : 'none' ?>;margin-top:4px;font-size:10px;background:var(--primary);color:#fff;border-radius:3px;padding:1px 8px">&#10003; Activa</span>
          <button class="btn btn-sm tpl-preview-btn <?= $activa ? 'btn-outline-primary' : 'btn-secondary' ?>"
                  onclick="event.stopPropagation();cfgPreviewPlantilla('recibo','<?= $id ?>')"
                  style="margin-top:6px;width:100%;font-size:11px">
            <i class="fas fa-eye"></i> <?= $activa ? 'Ver preview' : 'Ver y elegir' ?>
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
