<?php
$tplActual = $cfg['PlantillaCotizacion'] ?? 'T1';

$plantillas = [
  'T1' => [
    'nombre' => 'Formal',
    'desc'   => 'A4 · azul clásico + acento naranja',
    'html'   => '<div style="background:#2563eb;border-radius:3px 3px 0 0;padding:4px 6px;margin-bottom:3px;display:flex;justify-content:space-between;align-items:center"><div style="color:#fff;font-size:9px;font-weight:800">ELECTROSHOP</div><div style="background:#ea580c;color:#fff;border-radius:2px;padding:1px 5px;font-size:8px;font-weight:700">COT-00001</div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="background:#f1f5f9;border-left:2px solid #2563eb;padding:2px 4px;font-size:7px"><b>EMISIÓN</b><br>Ana López</div><div style="background:#f1f5f9;border-left:2px solid #10b981;padding:2px 4px;font-size:7px"><b>CLIENTE</b><br>Juan Pérez</div></div><div style="font-size:7px;background:#f8fafc;display:flex;justify-content:space-between;padding:2px 4px"><span>DJI Mini 4 Pro</span><span>$920</span></div><div style="background:#ea580c;color:#fff;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL Bs.</span><span>Bs.12,355</span></div>',
  ],
  'T2' => [
    'nombre' => 'Elegante Oscuro',
    'desc'   => 'A4 · slate + esmeralda premium',
    'html'   => '<div style="background:#1e293b;border-radius:3px 3px 0 0;padding:4px 6px;margin-bottom:3px;display:flex;justify-content:space-between;align-items:center"><div style="color:#fff;font-size:9px;font-weight:800">ELECTROSHOP</div><div style="background:#10b981;color:#fff;border-radius:2px;padding:1px 5px;font-size:8px;font-weight:700">COT-00001</div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="background:#f0fdf4;border-left:2px solid #10b981;padding:2px 4px;font-size:7px"><b style="color:#10b981">EMISIÓN</b><br>Ana López</div><div style="background:#f8fafc;border-left:2px solid #1e293b;padding:2px 4px;font-size:7px"><b>CLIENTE</b><br>Juan Pérez</div></div><div style="background:#ecfdf5;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>DJI Mini 4 Pro</span><span style="color:#10b981;font-weight:700">$920</span></div><div style="background:#1e293b;color:#6ee7b7;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL Bs.</span><span>Bs.12,355</span></div>',
  ],
  'T3' => [
    'nombre' => 'Minimalista',
    'desc'   => 'A4 · limpio · solo lo esencial',
    'html'   => '<div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:3px"><div style="font-size:9px;font-weight:800">Cotización — ElectroShop</div><div style="font-size:8px;font-weight:700;color:#2563eb">COT-00001</div></div><div style="font-size:7px;color:#64748b;margin-bottom:3px">Cliente: <b style="color:#0f172a">Juan Pérez</b></div><div style="border-bottom:2px solid #0f172a;display:flex;justify-content:space-between;font-size:7.5px;font-weight:700;padding-bottom:2px;margin-bottom:2px"><span>Cant.</span><span style="flex:1;padding:0 4px">Descripción</span><span>Precio</span></div><div style="font-size:7px;display:flex;justify-content:space-between"><span>1</span><span style="flex:1;padding:0 4px">DJI Mini 4 Pro</span><span>$920</span></div><div style="font-size:9px;font-weight:800;text-align:right;margin-top:3px;border-top:1px solid #ccc;padding-top:2px">USD $920.00</div>',
  ],
  'T4' => [
    'nombre' => 'Coral Profesional',
    'desc'   => 'A4 · rojo/coral · limpio y formal',
    'html'   => '<div style="border-left:5px solid #dc2626;padding:3px 6px;margin-bottom:3px"><div style="font-size:9px;font-weight:800;color:#0f172a">ELECTROSHOP</div><div style="font-size:7px;color:#64748b">Cochabamba, Bolivia</div></div><div style="background:#fef2f2;border-radius:2px;padding:2px 5px;margin-bottom:3px;display:flex;justify-content:space-between;font-size:7.5px"><span>COT-00001</span><span style="color:#dc2626;font-weight:700">Juan Pérez</span></div><div style="background:#fff5f5;display:flex;justify-content:space-between;font-size:7px;padding:2px 4px"><span>DJI Mini 4 Pro</span><span>$920</span></div><div style="background:#dc2626;color:#fff;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL</span><span>$920.00</span></div>',
  ],
  'T5' => [
    'nombre' => 'Tech Pro',
    'desc'   => 'A4 · cian/azul oscuro · tech moderno',
    'html'   => '<div style="background:#0c4a6e;border-radius:3px 3px 0 0;padding:4px 6px;margin-bottom:3px;display:flex;justify-content:space-between;align-items:center"><div style="color:#fff;font-size:9px;font-weight:800">ELECTROSHOP</div><div style="background:#06b6d4;color:#fff;border-radius:2px;padding:1px 5px;font-size:8px;font-weight:700">COT-00001</div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="background:#ecfeff;border-left:2px solid #06b6d4;padding:2px 4px;font-size:7px"><b style="color:#06b6d4">EMISIÓN</b><br>Ana López</div><div style="background:#f0f9ff;border-left:2px solid #0c4a6e;padding:2px 4px;font-size:7px"><b>CLIENTE</b><br>Juan Pérez</div></div><div style="background:#ecfeff;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>DJI Mini 4 Pro</span><span style="color:#06b6d4;font-weight:700">$920</span></div><div style="background:#0c4a6e;color:#67e8f9;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL Bs.</span><span>Bs.8,600</span></div>',
  ],
  'T6' => [
    'nombre' => 'Premium Dorado',
    'desc'   => 'A4 · ámbar/oro · presupuesto premium',
    'html'   => '<div style="background:linear-gradient(135deg,#92400e,#b45309);border-radius:3px 3px 0 0;padding:4px 6px;margin-bottom:3px;display:flex;justify-content:space-between;align-items:center"><div style="color:#fef3c7;font-size:9px;font-weight:800">ELECTROSHOP</div><div style="background:#fbbf24;color:#78350f;border-radius:2px;padding:1px 5px;font-size:8px;font-weight:800">COT-00001</div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:2px;margin-bottom:3px"><div style="background:#fffbeb;border-left:2px solid #d97706;padding:2px 4px;font-size:7px"><b style="color:#d97706">EMISIÓN</b><br>Ana López</div><div style="background:#fef9c3;border-left:2px solid #92400e;padding:2px 4px;font-size:7px"><b style="color:#92400e">CLIENTE</b><br>Juan Pérez</div></div><div style="background:#fffbeb;font-size:7px;display:flex;justify-content:space-between;padding:2px 4px"><span>DJI Mini 4 Pro</span><span style="color:#b45309;font-weight:700">$920</span></div><div style="background:linear-gradient(90deg,#92400e,#b45309);color:#fef3c7;border-radius:2px;padding:3px 5px;display:flex;justify-content:space-between;font-size:9px;font-weight:800;margin-top:3px"><span>TOTAL</span><span>Bs.8,600</span></div>',
  ],
];
?>
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-file-invoice"></i> Plantilla de Cotización</div>
  </div>
  <div class="card-body">
    <div class="tpl-grid" id="tplGridCotizacion">
      <?php foreach ($plantillas as $id => $tpl):
        $activa = $tplActual === $id;
      ?>
      <div class="tpl-card <?= $activa ? 'selected' : '' ?>"
           data-tpl="<?= $id ?>"
           onclick="cfgPreviewPlantilla('cotizacion','<?= $id ?>')">
        <div class="tpl-preview">
          <div class="tpl-preview-inner"><?= $tpl['html'] ?></div>
        </div>
        <div class="tpl-info">
          <div class="tpl-name"><?= $tpl['nombre'] ?></div>
          <div class="tpl-desc"><?= $tpl['desc'] ?></div>
          <span class="tpl-active-badge" style="display:<?= $activa ? 'inline-block' : 'none' ?>;margin-top:4px;font-size:10px;background:var(--primary);color:#fff;border-radius:3px;padding:1px 8px">&#10003; Activa</span>
          <button class="btn btn-sm tpl-preview-btn <?= $activa ? 'btn-outline-primary' : 'btn-secondary' ?>"
                  onclick="event.stopPropagation();cfgPreviewPlantilla('cotizacion','<?= $id ?>')"
                  style="margin-top:6px;width:100%;font-size:11px">
            <i class="fas fa-eye"></i> <?= $activa ? 'Ver preview' : 'Ver y elegir' ?>
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
