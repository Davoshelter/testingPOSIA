<?php
$totalProductos = $datosPaginados['total'] ?? 0;
$totalGeneral = array_sum(array_column($categorias, 'TotalProductos'));

function stockBadge($stock, $min) {
    if ($stock <= 0) return '<span class="badge badge-danger"><i class="fas fa-circle-xmark"></i> Agotado</span>';
    if ($stock <= $min) return '<span class="badge badge-warning"><i class="fas fa-triangle-exclamation"></i> Bajo</span>';
    return '<span class="badge badge-success"><i class="fas fa-circle-check"></i> Óptimo</span>';
}
?>
<div class="page-header">
  <div class="page-title">
    <h2>Gestión de Productos</h2>
    <p><?= $totalGeneral ?> productos registrados en el sistema</p>
  </div>
  <button class="btn btn-primary" onclick="ProductsModule.openForm()">
    <i class="fas fa-plus"></i> Nuevo Producto
  </button>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-boxes-stacked"></i> Catálogo de Productos</div>
    <div class="d-flex gap-8">
      <a href="<?= url('products', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&cat=<?= $catId ?>&status=<?= $estado ?>&sortDesc=<?= $sortDesc ? 'false' : 'true' ?>" class="btn btn-sm btn-secondary sort-toggle-btn" title="<?= $sortDesc ? 'Más antiguo primero' : 'Más reciente primero' ?>">
        <i class="fas <?= $sortDesc ? 'fa-arrow-down-wide-short' : 'fa-arrow-up-wide-short' ?>"></i>
        <span class="sort-label"><?= $sortDesc ? 'Más reciente' : 'Más antiguo' ?></span>
      </a>
      <select class="filter-select" id="prodStatusFilter" onchange="window.location.href='<?= url('products', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&cat=<?= $catId ?>&sortDesc=<?= $sortDesc?'true':'false' ?>&status='+this.value">
        <option value="all" <?= $estado==='all'?'selected':'' ?>>Todos los estados</option>
        <option value="activo" <?= $estado==='activo'?'selected':'' ?>>Activos</option>
        <option value="inactivo" <?= $estado==='inactivo'?'selected':'' ?>>Inactivos</option>
      </select>
    </div>
  </div>
  <div class="card-body" style="padding:14px 20px">
    <div class="chip-bar" style="margin-bottom:12px">
      <a href="<?= url('products', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&cat=0&status=<?= $estado ?>&sortDesc=<?= $sortDesc?'true':'false' ?>" class="chip <?= $catId===0?'chip-active':'' ?>">
        <i class="fas fa-th-large"></i> Todos
        <span class="chip-count"><?= $totalGeneral ?></span>
      </a>
      <?php foreach ($categorias as $c): ?>
      <a href="<?= url('products', 'ver') ?>&buscar=<?= urlencode($buscar) ?>&cat=<?= $c['Id'] ?>&status=<?= $estado ?>&sortDesc=<?= $sortDesc?'true':'false' ?>" class="chip <?= $catId==$c['Id']?'chip-active':'' ?>">
        <i class="fas <?= $c['Icono'] ?>" style="<?= $catId!=$c['Id']?'color:'.$c['Color']:'' ?>"></i> <?= htmlspecialchars($c['Nombre']) ?>
        <span class="chip-count"><?= $c['TotalProductos'] ?></span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="filter-bar">
      <form class="search-box" method="GET" style="margin:0">
        <input type="hidden" name="mod" value="products" />
        <input type="hidden" name="cat" value="<?= $catId ?>" />
        <input type="hidden" name="status" value="<?= htmlspecialchars($estado) ?>" />
        <input type="hidden" name="sortDesc" value="<?= $sortDesc?'true':'false' ?>" />
        <i class="fas fa-search"></i>
        <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>" placeholder="Buscar por nombre o código..." />
      </form>
      <a href="<?= url('products', 'ver') ?>" class="btn btn-sm btn-secondary"><i class="fas fa-rotate"></i> Refrescar</a>
    </div>
  </div>
  <div class="table-wrap">
    <table class="tbl-products mobile-cards">
      <thead>
        <tr>
          <th>Código</th><th>Producto</th><th>Categoría</th>
          <th>P. Compra</th><th>P. Venta</th><th>Margen</th>
          <th>Stock</th><th>Proveedor</th><th>Estado</th><th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($datosPaginados['items'])): ?>
          <tr><td colspan="10"><div class="empty-state"><i class="fas fa-box"></i><h4>Sin productos</h4><p>No se encontraron resultados</p></div></td></tr>
        <?php else: ?>
          <?php foreach($datosPaginados['items'] as $p): 
              $margin = $p['PrecioCompra'] > 0 ? ((($p['PrecioVenta'] - $p['PrecioCompra']) / $p['PrecioCompra']) * 100) : 100;
          ?>
          <tr>
            <td data-label="Código"><span class="badge badge-gray"><?= htmlspecialchars($p['Codigo']) ?></span></td>
            <td data-label="Producto">
              <div class="product-cell" style="display:flex;align-items:center;gap:10px">
                <?php if(!empty($p['Imagen'])): ?>
                  <div class="prod-icon" style="overflow:hidden;padding:0;width:32px;height:32px;border-radius:4px"><img src="<?= BASE_URL . $p['Imagen'] ?>" style="width:100%;height:100%;object-fit:cover;" /></div>
                <?php else: ?>
                  <div style="width:32px;height:32px;border-radius:4px;background:<?= $p['CategoriaColor'] ?: '#ccc' ?>;color:#fff;display:flex;align-items:center;justify-content:center"><i class="fas <?= $p['CategoriaIcono'] ?: 'fa-box' ?>"></i></div>
                <?php endif; ?>
                <div>
                  <div style="font-weight:600"><?= htmlspecialchars($p['Nombre']) ?></div>
                  <div style="font-size:11px;color:var(--text-3)"><?= htmlspecialchars($p['Unidad']) ?></div>
                </div>
              </div>
            </td>
            <td data-label="Categoría"><span class="badge" style="background:<?= $p['CategoriaColor']?:'#f1f5f9' ?>22;color:<?= $p['CategoriaColor']?:'#64748b' ?>"><i class="fas <?= $p['CategoriaIcono']?:'fa-box' ?>"></i> <?= htmlspecialchars($p['CategoriaNombre']?:'—') ?></span></td>
            <td data-label="P. Compra">$<?= number_format($p['PrecioCompra'], 2) ?></td>
            <td data-label="P. Venta"><strong>$<?= number_format($p['PrecioVenta'], 2) ?></strong></td>
            <td data-label="Margen"><span class="badge <?= $margin>=20?'badge-success':'badge-warning' ?>"><?= number_format($margin, 1) ?>%</span></td>
            <td data-label="Stock"><?= stockBadge($p['Stock'], $p['StockMinimo']) ?></td>
            <td data-label="Proveedor" style="font-size:12px"><?= htmlspecialchars($p['ProveedorNombre']?:'—') ?></td>
            <td data-label="Estado"><?= $p['Estado']==='activo'?'<span class="badge badge-success">Activo</span>':'<span class="badge badge-danger">Inactivo</span>' ?></td>
            <td data-label="Acciones">
              <div class="d-flex gap-8">
                <button class="btn btn-sm btn-secondary btn-icon" onclick='ProductsModule.openForm(<?= json_encode($p) ?>)' title="Editar"><i class="fas fa-pen"></i></button>
                <button class="btn btn-sm btn-outline-danger btn-icon" onclick="ProductsModule.deleteProduct(<?= $p['Id'] ?>, '<?= htmlspecialchars($p['Nombre'], ENT_QUOTES) ?>')" title="Eliminar"><i class="fas fa-trash"></i></button>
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
    $q = url('products', 'ver') . "&cat={$catId}&buscar=".urlencode($buscar)."&status={$estado}&sortDesc=".($sortDesc?'true':'false')."&page=";
    echo renderPaginacion($page, $datosPaginados['totalPages'], $q); 
    ?>
  <?php endif; ?>
</div>

<script>
const ProductsModule = {
    openForm(p = null) {
        const title = p ? 'Editar Producto' : 'Nuevo Producto';
        
        let catsHtml = '';
        `<?php foreach($categorias as $c): ?>`
            catsHtml += `<option value="<?= $c['Id'] ?>" ${p&&p.IdCategoria==<?= $c['Id'] ?>?'selected':''}><?= htmlspecialchars($c['Nombre']) ?></option>`;
        `<?php endforeach; ?>`
        
        let supsHtml = '<option value="">Sin proveedor</option>';
        `<?php foreach($proveedores['items'] as $s): ?>`
            supsHtml += `<option value="<?= $s['Id'] ?>" ${p&&p.IdProveedor==<?= $s['Id'] ?>?'selected':''}><?= htmlspecialchars($s['Nombre']) ?></option>`;
        `<?php endforeach; ?>`

        const units = ['und','kg','lt','gr'];
        let unitsHtml = units.map(u => `<option value="${u}" ${p&&p.Unidad===u?'selected':''}>${u.charAt(0).toUpperCase()+u.slice(1)}</option>`).join('');

        const imgUrl = p && p.Imagen ? `<?= BASE_URL ?>${p.Imagen}` : '';

        abrirModal(title, `
        <form onsubmit="ProductsModule.saveProduct(event, ${p ? p.Id : 0})">
          <div class="form-grid form-grid-2">
            <div class="form-group">
              <label>Código de Barras</label>
              <input class="form-control" name="codigo" value="${p?p.Codigo:''}" placeholder="Ej: LAC001" required />
            </div>
            <div class="form-group">
              <label>Nombre del Producto</label>
              <input class="form-control" name="nombre" value="${p?p.Nombre:''}" placeholder="Nombre del producto" required />
            </div>
            <div class="form-group">
              <label>Categoría</label>
              <select class="form-control" name="idCategoria" required>${catsHtml}</select>
            </div>
            <div class="form-group">
              <label>Proveedor</label>
              <select class="form-control" name="idProveedor">${supsHtml}</select>
            </div>
            <div class="form-group">
              <label>Precio de Compra ($)</label>
              <input class="form-control" name="precioCompra" type="number" step="0.01" min="0" value="${p?p.PrecioCompra:''}" required />
            </div>
            <div class="form-group">
              <label>Precio de Venta ($)</label>
              <input class="form-control" name="precioVenta" type="number" step="0.01" min="0" value="${p?p.PrecioVenta:''}" required />
            </div>
            <div class="form-group">
              <label>Stock Actual</label>
              <input class="form-control" name="stock" type="number" min="0" value="${p?p.Stock:0}" required />
            </div>
            <div class="form-group">
              <label>Stock Mínimo (alerta)</label>
              <input class="form-control" name="stockMinimo" type="number" min="0" value="${p?p.StockMinimo:10}" required />
            </div>
            <div class="form-group">
              <label>Unidad</label>
              <select class="form-control" name="unidad">${unitsHtml}</select>
            </div>
            <div class="form-group">
              <label>Estado</label>
              <select class="form-control" name="estado">
                <option value="activo" ${!p||p.Estado==='activo'?'selected':''}>Activo</option>
                <option value="inactivo" ${p&&p.Estado==='inactivo'?'selected':''}>Inactivo</option>
              </select>
            </div>
            <div class="form-group full">
              <label>Imagen del Producto</label>
              <div style="display:flex;align-items:center;gap:12px">
                <div id="prodImgPreview" style="width:72px;height:72px;border-radius:10px;background:var(--bg-2);display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;border:1px solid var(--border)">
                  ${imgUrl ? `<img src="${imgUrl}" style="width:100%;height:100%;object-fit:cover" />` : `<i class="fas fa-image" style="font-size:22px;color:var(--border)"></i>`}
                </div>
                <div style="flex:1">
                  <input type="file" id="prodImgInput" accept="image/*" style="display:none" onchange="ProductsModule._onImgFile(this)" />
                  <div style="display:flex;gap:8px;flex-wrap:wrap">
                    <button type="button" class="btn btn-sm btn-secondary" onclick="document.getElementById('prodImgInput').click()">
                      <i class="fas fa-upload"></i> Subir imagen
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="ProductsModule._removeImg()">
                      <i class="fas fa-trash"></i>
                    </button>
                  </div>
                  <div style="font-size:11px;color:var(--text-3);margin-top:5px">PNG/JPG/WebP — se enviará procesada en WebP</div>
                </div>
              </div>
              <input type="hidden" name="imagenBase64" id="prodImgData" value="" />
              <input type="hidden" name="eliminarImagen" id="prodImgDelete" value="0" />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
          </div>
        </form>`, 'modal-lg');
    },

    _onImgFile(input) {
        const file = input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => {
            const img = new Image();
            img.onload = () => {
                const MAX = 200;
                let w = img.width, h = img.height;
                const ratio = Math.min(MAX / w, MAX / h, 1);
                w = Math.round(w * ratio); h = Math.round(h * ratio);
                const canvas = document.createElement('canvas');
                canvas.width = w; canvas.height = h;
                canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                const dataUrl = canvas.toDataURL('image/webp', 0.85);
                document.getElementById('prodImgData').value = dataUrl;
                document.getElementById('prodImgDelete').value = '0';
                const prev = document.getElementById('prodImgPreview');
                if (prev) prev.innerHTML = `<img src="${dataUrl}" style="width:100%;height:100%;object-fit:cover" />`;
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    },

    _removeImg() {
        document.getElementById('prodImgData').value = '';
        document.getElementById('prodImgDelete').value = '1';
        document.getElementById('prodImgInput').value = '';
        const prev = document.getElementById('prodImgPreview');
        if (prev) prev.innerHTML = `<i class="fas fa-image" style="font-size:22px;color:var(--border)"></i>`;
    },

    saveProduct(e, id) {
        e.preventDefault();
        const fd = new FormData(e.target);
        if (id) fd.append('id', id);
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('products', 'guardar') ?>', { method: 'POST', body: fd })
            .then(r => r.json()).then(res => {
                if(res.success) {
                    showToast(res.message, 'success');
                    cerrarModal();
                    window.location.reload();
                } else showToast(res.message, 'error');
            });
    },

    deleteProduct(id, name) {
        abrirModal('Eliminar Producto', `
            <p>¿Eliminar <strong>${name}</strong>? Esta acción no se puede deshacer.</p>
            <div class="modal-footer" style="margin-top:20px">
                <button class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button class="btn btn-danger" onclick="ProductsModule.doDelete(${id})">Eliminar</button>
            </div>
        `, 'modal-sm');
    },

    doDelete(id) {
        const fd = new FormData();
        fd.append('id', id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('products', 'eliminar') ?>', { method: 'POST', body: fd })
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