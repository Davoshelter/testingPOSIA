<?php
$totalProveedores = $resumen['Total'] ?? 0;
$proveedoresActivos = $resumen['Activos'] ?? 0;
$categoriasAbastecidas = $resumen['CategoriasAbastecidas'] ?? 0;

$colors = ['#3b82f6','#ef4444','#10b981','#f59e0b','#8b5cf6','#06b6d4','#f97316','#ec4899'];
?>
<div class="page-header">
  <div class="page-title">
    <h2>Gestión de Proveedores</h2>
    <p><?= $totalProveedores ?> proveedores — <?= $proveedoresActivos ?> activos</p>
  </div>
  <button class="btn btn-primary" onclick="SuppliersModule.openForm()">
    <i class="fas fa-plus"></i> Nuevo Proveedor
  </button>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
  <div class="stat-card" style="--stat-color:var(--primary)">
    <div class="stat-info"><div class="stat-label">Total Proveedores</div><div class="stat-value"><?= $totalProveedores ?></div></div>
    <div class="stat-icon" style="background:var(--primary-l)"><i class="fas fa-truck" style="color:var(--primary)"></i></div>
  </div>
  <div class="stat-card" style="--stat-color:var(--secondary)">
    <div class="stat-info"><div class="stat-label">Activos</div><div class="stat-value"><?= $proveedoresActivos ?></div></div>
    <div class="stat-icon" style="background:var(--secondary-l)"><i class="fas fa-circle-check" style="color:var(--secondary)"></i></div>
  </div>
  <div class="stat-card" style="--stat-color:var(--warning)">
    <div class="stat-info"><div class="stat-label">Categorías Abastecidas</div><div class="stat-value"><?= $categoriasAbastecidas ?></div></div>
    <div class="stat-icon" style="background:var(--warning-l)"><i class="fas fa-tags" style="color:var(--warning)"></i></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-truck"></i> Lista de Proveedores</div>
    <div class="d-flex gap-8">
      <form class="search-box" style="margin:0" method="GET">
        <input type="hidden" name="mod" value="suppliers" />
        <input type="hidden" name="status" value="<?= htmlspecialchars($estado) ?>" />
        <input type="hidden" name="sortDesc" value="<?= $sortDesc ? 'true' : 'false' ?>" />
        <i class="fas fa-search"></i>
        <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>" placeholder="Buscar proveedor..." />
      </form>
      <a href="<?= url('suppliers', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&status=<?= $estado ?>&sortDesc=<?= $sortDesc ? 'false' : 'true' ?>" class="btn btn-sm btn-secondary sort-toggle-btn" title="<?= $sortDesc ? 'Más antiguo primero' : 'Más reciente primero' ?>">
        <i class="fas <?= $sortDesc ? 'fa-arrow-down-wide-short' : 'fa-arrow-up-wide-short' ?>"></i>
        <span class="sort-label"><?= $sortDesc ? 'Más reciente' : 'Más antiguo' ?></span>
      </a>
      <select class="filter-select" onchange="window.location.href='<?= url('suppliers', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&sortDesc=<?= $sortDesc?'true':'false' ?>&status='+this.value">
        <option value="all" <?= $estado==='all'?'selected':'' ?>>Todos</option>
        <option value="activo" <?= $estado==='activo'?'selected':'' ?>>Activos</option>
        <option value="inactivo" <?= $estado==='inactivo'?'selected':'' ?>>Inactivos</option>
      </select>
    </div>
  </div>
  <div class="table-wrap">
    <table class="tbl-suppliers mobile-cards">
      <thead>
        <tr><th>Empresa</th><th>Contacto</th><th>Email / Teléfono</th><th>RUC</th><th>Categorías</th><th>Condición Pago</th><th>Estado</th><th>Acciones</th></tr>
      </thead>
      <tbody>
        <?php if (empty($datosPaginados['items'])): ?>
          <tr><td colspan="8"><div class="empty-state"><i class="fas fa-truck"></i><h4>Sin proveedores</h4></div></td></tr>
        <?php else: ?>
          <?php foreach ($datosPaginados['items'] as $i => $s): 
              $color = $colors[$i % count($colors)];
              $initial = strtoupper(mb_substr($s['Nombre'], 0, 1));
              
              // Parse categorías
              $catsIds = json_decode($s['CategoriasIds'] ?: '[]', true) ?: [];
              $catsNombres = array_filter(array_map('trim', explode(',', $s['CategoriasNombres'] ?: '')));
              $catsHtml = '';
              if (!empty($catsNombres)) {
                  foreach ($catsNombres as $cn) {
                      $catsHtml .= '<span class="badge badge-gray"><i class="fas fa-tag"></i> '.htmlspecialchars($cn).'</span> ';
                  }
              }
          ?>
          <tr>
            <td data-label="Empresa">
              <div class="person-info" style="display:flex;align-items:center;gap:12px">
                <div class="person-avatar" style="width:40px;height:40px;border-radius:12px;background:<?= $color ?>;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:bold"><?= $initial ?></div>
                <div>
                  <div class="person-name" style="font-weight:600"><?= htmlspecialchars($s['Nombre']) ?></div>
                  <div class="person-sub" style="font-size:11px;color:var(--text-3)"><?= $s['TotalProductosAportados'] ?> productos</div>
                </div>
              </div>
            </td>
            <td data-label="Contacto" style="font-size:12px"><?= htmlspecialchars($s['Contacto'] ?: '—') ?></td>
            <td data-label="Email/Tel">
              <div style="font-size:12px"><?= htmlspecialchars($s['Email'] ?: '—') ?></div>
              <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($s['Telefono'] ?: '—') ?></div>
            </td>
            <td data-label="RUC" style="font-size:12px"><?= htmlspecialchars($s['Ruc'] ?: '—') ?></td>
            <td data-label="Categorías"><?= $catsHtml ?: '—' ?></td>
            <td data-label="Cond. Pago"><span class="badge badge-cyan"><?= htmlspecialchars($s['CondicionPago']) ?></span></td>
            <td data-label="Estado">
                <?= $s['Estado'] === 'activo' ? '<span class="badge badge-success">Activo</span>' : '<span class="badge badge-danger">Inactivo</span>' ?>
            </td>
            <td data-label="Acciones">
              <div class="d-flex gap-8">
                <button class="btn btn-sm btn-secondary btn-icon" onclick="SuppliersModule.viewDetail(<?= $s['Id'] ?>)" title="Ver detalle"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-secondary btn-icon" onclick="SuppliersModule.openForm(<?= $s['Id'] ?>)" title="Editar"><i class="fas fa-pen"></i></button>
                <button class="btn btn-sm btn-outline-danger btn-icon" onclick="SuppliersModule.deleteSupplier(<?= $s['Id'] ?>, <?= htmlspecialchars(json_encode($s['Nombre'])) ?>)" title="Eliminar"><i class="fas fa-trash"></i></button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($datosPaginados['totalPages'] > 1): ?>
    <?php 
    $q = url('suppliers', 'ver') . "&buscar=".urlencode($buscar)."&status={$estado}&sortDesc=".($sortDesc?'true':'false')."&page=";
    echo renderPaginacion($page, $datosPaginados['totalPages'], $q); 
    ?>
  <?php endif; ?>
</div>

<script>
const SuppliersModule = {
    viewDetail(id) {
        abrirModal('Cargando...', '<div style="padding:40px;text-align:center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
        fetch(`<?= url('suppliers', 'detalle') ?>&id=${id}`)
            .then(r => r.json())
            .then(res => {
                if(!res.success) { showToast(res.message, 'error'); cerrarModal(); return; }
                const { proveedor: s, productos: prods, movimientos: movs } = res.data;
                const terms = s.CondicionPago;
                const status = s.Estado === 'activo' ? 'Activo' : 'Inactivo';
                
                const tableProds = prods.map(p => `<tr><td><span class="badge badge-gray">${p.Codigo}</span></td><td>${p.Nombre}</td><td><span class="badge ${p.Stock<=p.StockMinimo?'badge-warning':'badge-success'}">${p.Stock}</span></td><td>$${parseFloat(p.PrecioCompra).toFixed(2)}</td></tr>`).join('');
                const tableMovs = movs.map(m => `
                    <div style="display:flex;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--border);font-size:12px">
                        <span>${new Date(m.Fecha).toLocaleString()} — ${m.ProductoNombre}</span>
                        <span class="badge badge-success">+${m.Cantidad}</span>
                    </div>`).join('');
                
                abrirModal(`Detalle Proveedor — ${s.Nombre}`, `
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-building"></i> Empresa</div><div style="font-weight:600;font-size:13px">${s.Nombre}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-user"></i> Contacto</div><div style="font-weight:600;font-size:13px">${s.Contacto || '-'}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-envelope"></i> Email</div><div style="font-weight:600;font-size:13px">${s.Email || '-'}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-phone"></i> Teléfono</div><div style="font-weight:600;font-size:13px">${s.Telefono || '-'}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-id-card"></i> RUC</div><div style="font-weight:600;font-size:13px">${s.Ruc || '-'}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-location-dot"></i> Dirección</div><div style="font-weight:600;font-size:13px">${s.Direccion || '-'}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-calendar-check"></i> Condición Pago</div><div style="font-weight:600;font-size:13px">${terms}</div></div>
                  <div style="background:var(--bg);padding:12px;border-radius:var(--radius-sm)"><div style="font-size:10px;color:var(--text-3);font-weight:600;text-transform:uppercase;margin-bottom:4px"><i class="fas fa-circle"></i> Estado</div><div style="font-weight:600;font-size:13px">${status}</div></div>
                </div>
                <h4 style="font-size:13px;font-weight:700;margin-bottom:10px">Productos Suministrados (${prods.length})</h4>
                <div style="max-height:200px;overflow-y:auto">
                  <table style="font-size:12px"><thead><tr><th>Código</th><th>Producto</th><th>Stock</th><th>P. Compra</th></tr></thead>
                  <tbody>${tableProds || '<tr><td colspan="4">No hay productos.</td></tr>'}</tbody></table>
                </div>
                ${movs.length>0 ? `
                <h4 style="font-size:13px;font-weight:700;margin:16px 0 10px">Últimas Entregas</h4>
                <div style="max-height:120px;overflow-y:auto">${tableMovs}</div>` : ''}
                <div class="modal-footer">
                  <button class="btn btn-secondary" onclick="cerrarModal()">Cerrar</button>
                  <button class="btn btn-primary" onclick="cerrarModal(); SuppliersModule.openForm(${id})">Editar</button>
                </div>`, 'modal-lg');
            }).catch(() => { showToast('Error al cargar', 'error'); cerrarModal(); });
    },
    
    openForm(id = 0) {
        const url = id ? `<?= url('suppliers', 'detalle') ?>&id=${id}` : null;
        const doOpen = (s = null) => {
            const title = id ? 'Editar Proveedor' : 'Nuevo Proveedor';
            const cats = s && s.CategoriasIds ? JSON.parse(s.CategoriasIds) : [];
            const termOptions = ['7 días','15 días','30 días','45 días','60 días','Contado'];
            
            const todasCategorias = <?= json_encode($categorias) ?>;
            let catsOptions = '';
            todasCategorias.forEach(c => {
                const isSelected = cats.includes(parseInt(c.Id)) ? 'selected' : '';
                catsOptions += `<option value="${c.Id}" ${isSelected}>${c.Nombre}</option>`;
            });
            
            abrirModal(title, `
            <form onsubmit="SuppliersModule.saveSupplier(event, ${id})">
              <div class="form-grid form-grid-2">
                <div class="form-group full">
                  <label>Nombre de la Empresa</label>
                  <input class="form-control" name="nombre" value="${s?s.Nombre:''}" required placeholder="Empresa S.A." />
                </div>
                <div class="form-group">
                  <label>Persona de Contacto</label>
                  <input class="form-control" name="contacto" value="${s?s.Contacto:''}" placeholder="Juan Pérez" />
                </div>
                <div class="form-group">
                  <label>RUC</label>
                  <input class="form-control" name="ruc" value="${s?s.Ruc:''}" placeholder="0912345678001" />
                </div>
                <div class="form-group">
                  <label>Email</label>
                  <input class="form-control" name="email" type="email" value="${s?s.Email:''}" placeholder="ventas@empresa.com" />
                </div>
                <div class="form-group">
                  <label>Teléfono</label>
                  <input class="form-control" name="telefono" value="${s?s.Telefono:''}" placeholder="042-000-000" />
                </div>
                <div class="form-group">
                  <label>Condición de Pago</label>
                  <select class="form-control" name="condicionPago">
                    ${termOptions.map(t=>`<option ${s&&s.CondicionPago===t?'selected':''}>${t}</option>`).join('')}
                  </select>
                </div>
                <div class="form-group">
                  <label>Estado</label>
                  <select class="form-control" name="estado">
                    <option value="activo" ${!s||s.Estado==='activo'?'selected':''}>Activo</option>
                    <option value="inactivo" ${s&&s.Estado==='inactivo'?'selected':''}>Inactivo</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Categorías Abastecidas</label>
                  <select class="form-control" name="categorias[]" multiple style="height:100px">
                    ${catsOptions}
                  </select>
                  <small style="color:var(--text-3)">Ctrl+Click para selección múltiple</small>
                </div>
                <div class="form-group full">
                  <label>Dirección</label>
                  <input class="form-control" name="direccion" value="${s?s.Direccion:''}" placeholder="Dirección de la empresa" />
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
              </div>
            </form>`, 'modal-lg');
        };
        
        if (id) {
            fetch(url).then(r=>r.json()).then(res => doOpen(res.data.proveedor));
        } else {
            doOpen(null);
        }
    },
    
    saveSupplier(e, id) {
        e.preventDefault();
        const fd = new FormData(e.target);
        if (id) fd.append('id', id);
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('suppliers', 'guardar') ?>', { method: 'POST', body: fd })
            .then(r => r.json()).then(res => {
                if(res.success) {
                    showToast(res.message, 'success');
                    cerrarModal();
                    window.location.reload();
                } else showToast(res.message, 'error');
            });
    },
    
    deleteSupplier(id, name) {
        abrirModal('Eliminar Proveedor', `
            <p>¿Eliminar a <strong>${name}</strong>?</p>
            <div class="modal-footer" style="margin-top:20px">
                <button class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button class="btn btn-danger" onclick="SuppliersModule.doDelete(${id})">Eliminar</button>
            </div>
        `, 'modal-sm');
    },
    
    doDelete(id) {
        const fd = new FormData();
        fd.append('id', id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('suppliers', 'eliminar') ?>', { method: 'POST', body: fd })
            .then(r => r.json()).then(res => {
                if (res.success) {
                    showToast(res.message, 'success');
                    cerrarModal();
                    window.location.reload();
                } else {
                    showToast(res.message, 'error');
                    cerrarModal();
                }
            });
    }
};
</script>
