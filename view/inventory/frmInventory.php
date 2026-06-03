<?php
$optimo = $resumen['StockOptimo'] ?? 0;
$bajo = $resumen['StockBajo'] ?? 0;
$sin = $resumen['SinStock'] ?? 0;
$valor = $resumen['ValorTotal'] ?? 0;

function stockBadge($stock, $min) {
    if ($stock <= 0) return '<span class="badge badge-danger"><i class="fas fa-circle-xmark"></i> Agotado</span>';
    if ($stock <= $min) return '<span class="badge badge-warning"><i class="fas fa-triangle-exclamation"></i> Bajo</span>';
    return '<span class="badge badge-success"><i class="fas fa-circle-check"></i> Óptimo</span>';
}
?>
<div class="page-header">
  <div class="page-title">
    <h2>Gestión de Inventario</h2>
    <p>Control de stock y movimientos</p>
  </div>
  <div class="d-flex gap-8">
    <button class="btn btn-primary" onclick="InventoryModule.openMovement('entrada')">
      <i class="fas fa-arrow-down"></i> Entrada
    </button>
    <button class="btn btn-outline-danger" onclick="InventoryModule.openMovement('salida')">
      <i class="fas fa-arrow-up"></i> Salida
    </button>
  </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:16px">
  <div class="stat-card" style="--stat-color:var(--secondary)">
    <div class="stat-info">
      <div class="stat-label">Productos en Stock</div>
      <div class="stat-value"><?= $optimo ?></div>
      <div class="stat-change up"><i class="fas fa-circle-check"></i>Nivel óptimo</div>
    </div>
    <div class="stat-icon" style="background:var(--secondary-l)"><i class="fas fa-box-open" style="color:var(--secondary)"></i></div>
  </div>
  <div class="stat-card" style="--stat-color:var(--warning)">
    <div class="stat-info">
      <div class="stat-label">Stock Bajo</div>
      <div class="stat-value"><?= $bajo ?></div>
      <div class="stat-change down"><i class="fas fa-triangle-exclamation"></i>Requieren reposición</div>
    </div>
    <div class="stat-icon" style="background:var(--warning-l)"><i class="fas fa-triangle-exclamation" style="color:var(--warning)"></i></div>
  </div>
  <div class="stat-card" style="--stat-color:var(--danger)">
    <div class="stat-info">
      <div class="stat-label">Sin Stock</div>
      <div class="stat-value"><?= $sin ?></div>
      <div class="stat-change down"><i class="fas fa-circle-xmark"></i>Urgente</div>
    </div>
    <div class="stat-icon" style="background:var(--danger-l)"><i class="fas fa-circle-xmark" style="color:var(--danger)"></i></div>
  </div>
  <div class="stat-card" style="--stat-color:var(--primary)">
    <div class="stat-info">
      <div class="stat-label">Valor del Inventario</div>
      <div class="stat-value">$<?= number_format($valor, 2) ?></div>
      <div class="stat-change up"><i class="fas fa-dollar-sign"></i>Costo total</div>
    </div>
    <div class="stat-icon" style="background:var(--primary-l)"><i class="fas fa-dollar-sign" style="color:var(--primary)"></i></div>
  </div>
</div>

<div class="report-tabs" style="margin-bottom:16px">
  <a href="<?= url('inventory', 'ver') ?>&tab=stock" class="report-tab <?= $tab==='stock'?'active':'' ?>">
    <i class="fas fa-warehouse"></i> Stock Actual
  </a>
  <a href="<?= url('inventory', 'ver') ?>&tab=alerts" class="report-tab <?= $tab==='alerts'?'active':'' ?>">
    <i class="fas fa-triangle-exclamation"></i> Alertas (<?= $bajo + $sin ?>)
  </a>
  <a href="<?= url('inventory', 'ver') ?>&tab=movements" class="report-tab <?= $tab==='movements'?'active':'' ?>">
    <i class="fas fa-arrows-up-down"></i> Movimientos
  </a>
</div>

<div id="invTabContent">
<?php if ($tab === 'stock'): ?>
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-list"></i> Lista de Inventario</div>
      <div class="d-flex gap-8">
        <form action="<?= url('inventory', 'ver') ?>" method="GET" class="search-box" style="margin:0; max-width:280px">
          <input type="hidden" name="mod" value="inventory">
          <input type="hidden" name="tab" value="stock">
          <input type="hidden" name="cat" value="<?= htmlspecialchars($cat) ?>">
          <input type="hidden" name="sortDesc" value="<?= $sortDesc ? '1' : '0' ?>">
          <i class="fas fa-search"></i>
          <input type="text" name="buscar" value="<?= htmlspecialchars($buscar ?? '') ?>" placeholder="Buscar producto..." />
        </form>
        <a href="<?= url('inventory', 'ver') ?>&tab=stock&buscar=<?= urlencode($buscar ?? '') ?>&cat=<?= urlencode($cat) ?>&sortDesc=<?= $sortDesc ? '0' : '1' ?>" 
           class="btn btn-sm btn-secondary sort-toggle-btn" title="<?= $sortDesc ? 'Más antiguo primero' : 'Más reciente primero' ?>">
          <i class="fas <?= $sortDesc ? 'fa-arrow-down-wide-short' : 'fa-arrow-up-wide-short' ?>"></i>
          <span class="sort-label"><?= $sortDesc ? 'Más reciente' : 'Más antiguo' ?></span>
        </a>
      </div>
    </div>
    <div class="card-body" style="padding:12px 20px 4px">
      <div class="chip-bar">
        <a href="<?= url('inventory', 'ver') ?>&tab=stock&buscar=<?= urlencode($buscar ?? '') ?>&sortDesc=<?= $sortDesc ? '1' : '0' ?>&cat=all" class="chip <?= $cat==='all'?'chip-active':'' ?>">
          <i class="fas fa-th-large"></i> Todos
        </a>
        <?php foreach($categorias as $c): ?>
        <a href="<?= url('inventory', 'ver') ?>&tab=stock&buscar=<?= urlencode($buscar ?? '') ?>&sortDesc=<?= $sortDesc ? '1' : '0' ?>&cat=<?= $c['Id'] ?>" class="chip <?= $cat == $c['Id'] ? 'chip-active' : '' ?>">
          <i class="fas <?= $c['Icono'] ?>" style="<?= $cat != $c['Id'] ? 'color:'.$c['Color'] : '' ?>"></i> <?= htmlspecialchars($c['Nombre']) ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="table-wrap">
      <table class="tbl-stock mobile-cards">
        <thead>
          <tr><th>Código</th><th>Producto</th><th>Categoría</th><th>Stock Actual</th><th>Stock Mín.</th><th>Estado</th><th>P. Compra</th><th>Valor</th><th>Ajustar</th></tr>
        </thead>
        <tbody>
          <?php if(empty($productos['items'])): ?>
            <tr><td colspan="9" style="text-align:center;padding:30px">No hay productos en inventario.</td></tr>
          <?php else: ?>
            <?php foreach($productos['items'] as $p): 
                $val = $p['Stock'] * $p['PrecioCompra'];
                $pct = min(100, round($p['Stock'] / max($p['StockMinimo'] * 3, 1) * 100));
                $color = $p['Stock'] <= 0 ? 'var(--danger)' : ($p['Stock'] <= $p['StockMinimo'] ? 'var(--warning)' : 'var(--secondary)');
            ?>
            <tr>
              <td data-label="Código"><span class="badge badge-gray"><?= htmlspecialchars($p['Codigo']) ?></span></td>
              <td data-label="Producto">
                <div class="product-cell" style="display:flex;align-items:center;gap:10px">
                  <div style="width:32px;height:32px;border-radius:4px;background:<?= $p['CategoriaColor'] ?: '#ccc' ?>;color:#fff;display:flex;align-items:center;justify-content:center"><i class="fas <?= $p['CategoriaIcono'] ?: 'fa-box' ?>"></i></div>
                  <span style="font-weight:600"><?= htmlspecialchars($p['Nombre']) ?></span>
                </div>
              </td>
              <td data-label="Categoría"><span style="font-size:12px;color:var(--text-2)"><?= htmlspecialchars($p['CategoriaNombre'] ?: '—') ?></span></td>
              <td data-label="Stock Actual">
                <div class="stock-bar-wrap" style="width:100px; display:inline-block">
                  <div class="stock-bar" style="background:var(--bg-3); height:6px; border-radius:3px; overflow:hidden; margin-bottom:4px"><div class="stock-bar-fill" style="width:<?= $pct ?>%;background:<?= $color ?>; height:100%"></div></div>
                  <div class="stock-val" style="font-size:11px"><strong><?= $p['Stock'] ?></strong> <?= $p['Unidad'] ?></div>
                </div>
              </td>
              <td data-label="Stock Mín."><?= $p['StockMinimo'] ?> <?= $p['Unidad'] ?></td>
              <td data-label="Estado"><?= stockBadge($p['Stock'], $p['StockMinimo']) ?></td>
              <td data-label="P. Compra">$<?= number_format($p['PrecioCompra'], 2) ?></td>
              <td data-label="Valor"><strong>$<?= number_format($val, 2) ?></strong></td>
              <td data-label="Ajustar">
                <div class="d-flex gap-8">
                  <button class="btn btn-sm btn-success btn-icon" onclick="InventoryModule.quickAdjust(<?= $p['Id'] ?>, '+', <?= htmlspecialchars(json_encode($p['Nombre'])) ?>, <?= $p['Stock'] ?>, '<?= $p['Unidad'] ?>', '<?= $p['CategoriaColor'] ?>', '<?= $p['CategoriaIcono'] ?>')" title="Agregar"><i class="fas fa-plus"></i></button>
                  <button class="btn btn-sm btn-outline-danger btn-icon" onclick="InventoryModule.quickAdjust(<?= $p['Id'] ?>, '-', <?= htmlspecialchars(json_encode($p['Nombre'])) ?>, <?= $p['Stock'] ?>, '<?= $p['Unidad'] ?>', '<?= $p['CategoriaColor'] ?>', '<?= $p['CategoriaIcono'] ?>')" title="Reducir"><i class="fas fa-minus"></i></button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    
    <?php if($productos['totalPages'] > 1): ?>
      <?php 
      $q = url('inventory', 'ver') . "&tab=stock&cat=".urlencode($cat)."&buscar=".urlencode($buscar)."&sortDesc=".($sortDesc?'1':'0')."&page="; 
      echo renderPaginacion($page, $productos['totalPages'], $q);
      ?>
    <?php endif; ?>
  </div>

<?php elseif ($tab === 'alerts'): ?>
  <div class="grid-2">
    <div class="card">
      <div class="card-header"><div class="card-title" style="color:var(--danger)"><i class="fas fa-circle-xmark"></i> Sin Stock (<?= count($outStock) ?>)</div></div>
      <div class="card-body">
        <?php if(empty($outStock)): ?>
          <div class="empty-state"><i class="fas fa-circle-check" style="color:var(--secondary)"></i><h4>¡Sin agotados!</h4></div>
        <?php else: ?>
          <div class="alert-list" style="display:flex;flex-direction:column;gap:10px;padding:15px">
            <?php foreach($outStock as $p): ?>
            <div class="alert-item" style="border:1px solid var(--border);border-left:4px solid var(--danger);border-radius:8px;padding:12px;display:flex;align-items:center;gap:12px;background:var(--bg-1)">
              <div style="width:40px;height:40px;border-radius:6px;background:<?= $p['CategoriaColor']?:'#ccc' ?>;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas <?= $p['CategoriaIcono']?:'fa-box' ?>"></i></div>
              <div style="flex:1"><div class="alert-name" style="font-weight:600"><?= htmlspecialchars($p['Nombre']) ?></div><div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($p['Codigo']) ?></div></div>
              <button class="btn btn-sm btn-primary" onclick="InventoryModule.openMovement('entrada', <?= $p['Id'] ?>)"><i class="fas fa-arrow-down"></i> Reponer</button>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title" style="color:var(--warning)"><i class="fas fa-triangle-exclamation"></i> Stock Bajo (<?= count($lowStock) ?>)</div></div>
      <div class="card-body">
        <?php if(empty($lowStock)): ?>
          <div class="empty-state"><i class="fas fa-circle-check" style="color:var(--secondary)"></i><h4>Stock en buen nivel</h4></div>
        <?php else: ?>
          <div class="alert-list" style="display:flex;flex-direction:column;gap:10px;padding:15px">
            <?php foreach($lowStock as $p): ?>
            <div class="alert-item" style="border:1px solid var(--warning);border-left:4px solid var(--warning);background:var(--warning-l);border-radius:8px;padding:12px;display:flex;align-items:center;gap:12px">
              <div style="width:40px;height:40px;border-radius:6px;background:<?= $p['CategoriaColor']?:'#ccc' ?>;color:#fff;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas <?= $p['CategoriaIcono']?:'fa-box' ?>"></i></div>
              <div style="flex:1"><div class="alert-name" style="font-weight:600"><?= htmlspecialchars($p['Nombre']) ?></div><div style="font-size:11px;color:var(--text-3)"><?= $p['Stock'] ?> de mín. <?= $p['StockMinimo'] ?></div></div>
              <button class="btn btn-sm btn-warning" onclick="InventoryModule.openMovement('entrada', <?= $p['Id'] ?>)"><i class="fas fa-arrow-down"></i> Reponer</button>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

<?php elseif ($tab === 'movements'): ?>
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-history"></i> Historial de Movimientos (Kardex)</div>
    </div>
    <div class="card-body" style="padding:14px 20px">
      <div class="filter-bar">
        <form class="search-box" method="GET" style="margin:0;width:100%; display:flex; gap:10px">
          <input type="hidden" name="mod" value="inventory">
          <input type="hidden" name="tab" value="movements">
          <select class="form-control" name="idProd" style="max-width:300px">
              <option value="0">Todos los productos</option>
              <?php foreach($productosSimples as $ps): ?>
                  <option value="<?= $ps['Id'] ?>" <?= $idProducto == $ps['Id'] ? 'selected' : '' ?>><?= htmlspecialchars($ps['Nombre']) ?> (<?= $ps['Stock'] ?>)</option>
              <?php endforeach; ?>
          </select>
          <select class="form-control" name="tipo" style="max-width:200px">
              <option value="all" <?= $tipo === 'all' ? 'selected' : '' ?>>Todos los movimientos</option>
              <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Entradas</option>
              <option value="salida" <?= $tipo === 'salida' ? 'selected' : '' ?>>Salidas</option>
              <option value="ajuste" <?= $tipo === 'ajuste' ? 'selected' : '' ?>>Ajustes</option>
          </select>
          <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrar</button>
          <a href="<?= url('inventory', 'ver') ?>&tab=movements" class="btn btn-outline-secondary" title="Limpiar"><i class="fas fa-times"></i></a>
        </form>
      </div>
    </div>
    <div class="table-wrap">
      <table class="tbl-products mobile-cards">
        <thead>
          <tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Motivo</th><th>Proveedor</th><th>Responsable</th></tr>
        </thead>
        <tbody>
          <?php if(empty($movimientosPaginados['items'])): ?>
          <tr><td colspan="7"><div class="empty-state"><i class="fas fa-box-open"></i><h4>Sin movimientos</h4><p>No se encontraron registros</p></div></td></tr>
          <?php else: ?>
            <?php foreach($movimientosPaginados['items'] as $m): 
                $t = strtolower($m['Tipo']);
                $badgeClass = 'badge-gray';
                $icon = 'fa-exchange-alt';
                if($t === 'entrada' || $t === 'compra') { $badgeClass = 'badge-success'; $icon = 'fa-arrow-down'; }
                if($t === 'salida' || $t === 'venta') { $badgeClass = 'badge-danger'; $icon = 'fa-arrow-up'; }
                if($t === 'ajuste') { $badgeClass = 'badge-warning'; $icon = 'fa-sliders-h'; }
            ?>
            <tr>
              <td data-label="Fecha" style="font-size:13px; white-space:nowrap"><?= date('d/m/Y H:i', strtotime($m['Fecha'])) ?></td>
              <td data-label="Producto"><strong><?= htmlspecialchars($m['ProductoNombre']) ?></strong></td>
              <td data-label="Tipo"><span class="badge <?= $badgeClass ?>"><i class="fas <?= $icon ?>"></i> <?= ucfirst($t) ?></span></td>
              <td data-label="Cantidad">
                  <span style="font-weight:bold; color:<?= ($t==='entrada'||$t==='compra')?'var(--success)':'var(--danger)' ?>">
                      <?= ($t==='entrada'||$t==='compra')?'+':'-' ?><?= $m['Cantidad'] ?>
                  </span>
              </td>
              <td data-label="Motivo" style="font-size:12px; max-width:250px"><?= htmlspecialchars($m['Motivo'] ?: '—') ?></td>
              <td data-label="Proveedor" style="font-size:12px"><?= htmlspecialchars($m['ProveedorNombre'] ?: '—') ?></td>
              <td data-label="Responsable" style="font-size:12px">
                  <div><i class="fas fa-user" style="color:var(--text-3)"></i> <?= htmlspecialchars($m['TrabajadorNombre']) ?></div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php if($movimientosPaginados['totalPages'] > 1): ?>
      <?php
      $q = url('inventory', 'ver') . "&tab=movements&idProd={$idProducto}&tipo=".urlencode($tipo)."&page=";
      echo renderPaginacion($page, $movimientosPaginados['totalPages'], $q);
      ?>
    <?php endif; ?>
  </div>
<?php endif; ?>
</div>

<script>
const InventoryModule = {
    quickAdjust(id, dir, name, currentStock, unit, color, icon) {
        const label = dir === '+' ? 'Cantidad a agregar' : 'Cantidad a reducir';
        abrirModal(`Ajuste de Stock — ${name}`, `
        <div style="text-align:center;margin-bottom:16px">
          <div style="width:64px;height:64px;border-radius:12px;background:${color||'#ccc'};color:#fff;display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto">
            <i class="fas ${icon||'fa-box'}"></i>
          </div>
          <h3 style="margin-top:12px">${name}</h3>
          <p style="color:var(--text-2)">Stock actual: <strong>${currentStock} ${unit}</strong></p>
        </div>
        <form onsubmit="InventoryModule.saveAdjustment(event, '${dir === '+' ? 'entrada' : 'salida'}', ${id})">
          <div class="form-group">
            <label>${label}</label>
            <input class="form-control" type="number" name="cantidad" min="1" value="1" required />
          </div>
          <div class="form-group">
            <label>Motivo</label>
            <input class="form-control" name="motivo" placeholder="Ej: Reposición, Merma, etc." required />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-check"></i> Aplicar
            </button>
          </div>
        </form>
        `, 'modal-sm');
    },

    openMovement(type, preselProdId = '') {
        const isEntrada = type === 'entrada';
        let prodsOptions = `<option value="">Seleccionar producto...</option>`;
        `<?php foreach($productosSimples as $ps): ?>`
            prodsOptions += `<option value="<?= $ps['Id'] ?>" ${preselProdId == <?= $ps['Id'] ?> ? 'selected' : ''}><?= htmlspecialchars($ps['Nombre']) ?> (Stock: <?= $ps['Stock'] ?>)</option>`;
        `<?php endforeach; ?>`
        
        let supOptions = `<option value="">Sin proveedor</option>`;
        `<?php foreach($proveedores as $s): ?>`
            supOptions += `<option value="<?= $s['Id'] ?>"><?= htmlspecialchars($s['Nombre']) ?></option>`;
        `<?php endforeach; ?>`

        abrirModal(`Registrar ${isEntrada ? 'Entrada' : 'Salida'} de Inventario`, `
        <form onsubmit="InventoryModule.saveMovementForm(event, '${type}')">
          <div class="form-grid form-grid-2">
            <div class="form-group full">
              <label>Producto</label>
              <select class="form-control" name="idProducto" required>
                ${prodsOptions}
              </select>
            </div>
            <div class="form-group">
              <label>Cantidad</label>
              <input class="form-control" name="cantidad" type="number" min="1" value="1" required />
            </div>
            <div class="form-group">
              <label>Fecha</label>
              <input class="form-control" type="date" value="<?= date('Y-m-d') ?>" readonly disabled />
            </div>
            ${isEntrada ? `
            <div class="form-group full">
              <label>Proveedor (Opcional)</label>
              <select class="form-control" name="idProveedor">
                ${supOptions}
              </select>
            </div>
            ` : ''}
            <div class="form-group full">
              <label>Motivo</label>
              <input class="form-control" name="motivo" placeholder="${isEntrada ? 'Ej: Pedido semanal, Reposición...' : 'Ej: Vencimiento, Merma, Devolución...'}" required />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Registrar</button>
          </div>
        </form>`, 'modal-md');
    },

    saveAdjustment(e, tipo, idProducto) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const fd = new FormData(form);
        fd.append('tipo', tipo);
        fd.append('idProducto', idProducto);
        this._submitForm(fd, btn);
    },

    saveMovementForm(e, tipo) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');
        const fd = new FormData(form);
        fd.append('tipo', tipo);
        this._submitForm(fd, btn);
    },
    
    _submitForm(fd, btn) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            fd.append('csrf_token', csrfToken.getAttribute('content'));
        }
        
        const oldHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
        
        fetch('<?= url('inventory', 'registrar-ajuste') ?>', {
            method: 'POST',
            body: fd
        })
        .then(res => res.json())
        .then(res => {
            if(res.success) {
                showToast(res.message, 'success');
                cerrarModal();
                window.location.reload();
            } else {
                showToast(res.message, 'error');
                btn.disabled = false;
                btn.innerHTML = oldHtml;
            }
        })
        .catch(() => {
            showToast('Error de conexión', 'error');
            btn.disabled = false;
            btn.innerHTML = oldHtml;
        });
    }
};
</script>
