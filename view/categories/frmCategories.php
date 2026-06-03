<?php
$totalCat = count($categorias);
$totalProd = array_sum(array_column($categorias, 'TotalProductos'));

function stockBadge($stock, $min) {
    if ($stock <= 0) return '<span class="badge badge-danger"><i class="fas fa-circle-xmark"></i> Agotado</span>';
    if ($stock <= $min) return '<span class="badge badge-warning"><i class="fas fa-triangle-exclamation"></i> Bajo</span>';
    return '<span class="badge badge-success"><i class="fas fa-circle-check"></i> Óptimo</span>';
}
?>
<div class="page-header">
  <div class="page-title">
    <h2>Gestión de Categorías</h2>
    <p><?= $totalCat ?> categorías — <?= $totalProd ?> productos totales</p>
  </div>
  <button class="btn btn-primary" onclick="CategoriesModule.openForm()">
    <i class="fas fa-plus"></i> Nueva Categoría
  </button>
</div>

<!-- Category Cards Grid -->
<div class="category-cards-grid" style="margin-bottom:24px">
  <?php foreach ($categorias as $cat): ?>
  <div class="category-card">
    <div style="display:flex;align-items:center;justify-content:space-between">
      <div class="cat-card-icon" style="background:<?= $cat['ColorFondo'] ?>;color:<?= $cat['Color'] ?>">
        <i class="fas <?= $cat['Icono'] ?>"></i>
      </div>
      <div class="d-flex gap-8">
        <button class="btn btn-sm btn-secondary btn-icon" onclick='CategoriesModule.openForm(<?= json_encode($cat) ?>)'><i class="fas fa-pen"></i></button>
        <button class="btn btn-sm btn-outline-danger btn-icon" onclick="CategoriesModule.deleteCategory(<?= $cat['Id'] ?>, '<?= htmlspecialchars($cat['Nombre'], ENT_QUOTES) ?>', <?= $cat['TotalProductos'] ?>)"><i class="fas fa-trash"></i></button>
      </div>
    </div>
    <div>
      <div class="cat-card-name"><?= htmlspecialchars($cat['Nombre']) ?></div>
      <div class="cat-card-desc" style="font-size:11.5px;color:var(--text-2);margin:4px 0;min-height:34px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($cat['Descripcion']) ?></div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      <span class="badge badge-primary"><i class="fas fa-box"></i><?= $cat['TotalProductos'] ?> productos</span>
      <span class="badge badge-success"><i class="fas fa-circle-check"></i><?= $cat['ProductosActivos'] ?> activos</span>
      <span class="badge badge-gray"><i class="fas fa-arrow-trend-up"></i><?= number_format($cat['TotalVendidos']) ?> vendidos</span>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Products by category table -->
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-table"></i> Productos por Categoría</div>
    <select class="filter-select" onchange="window.location.href='<?= url('categories', 'ver') ?>&cat='+this.value">
      <option value="0">Todas las categorías</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= $c['Id'] ?>" <?= $catId == $c['Id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['Nombre']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="table-wrap">
    <table class="tbl-categories mobile-cards">
      <thead>
        <tr><th>Categoría</th><th>Código</th><th>Producto</th><th>Stock</th><th>P. Venta</th><th>Ventas</th></tr>
      </thead>
      <tbody>
        <?php if (empty($productosCategoria['items'])): ?>
          <tr><td colspan="6"><div class="empty-state"><i class="fas fa-tags"></i><h4>Sin productos</h4><p>No se encontraron productos en esta categoría.</p></div></td></tr>
        <?php else: ?>
          <?php foreach ($productosCategoria['items'] as $p): ?>
          <tr>
            <td data-label="Categoría"><span class="badge" style="background:<?= $p['CategoriaColor'] ?: '#ccc' ?>22;color:<?= $p['CategoriaColor'] ?: '#64748b' ?>"><i class="fas <?= $p['CategoriaIcono'] ?: 'fa-box' ?>"></i> <?= htmlspecialchars($p['CategoriaNombre'] ?: '—') ?></span></td>
            <td data-label="Código"><span class="badge badge-gray"><?= htmlspecialchars($p['Codigo']) ?></span></td>
            <td data-label="Producto">
              <div class="product-cell" style="display:flex;align-items:center;gap:10px">
                <?php if(!empty($p['Imagen'])): ?>
                  <img src="<?= BASE_URL . $p['Imagen'] ?>" style="width:32px;height:32px;border-radius:4px;object-fit:cover" />
                <?php else: ?>
                  <div style="width:32px;height:32px;border-radius:4px;background:<?= $p['CategoriaColor'] ?: '#ccc' ?>;color:#fff;display:flex;align-items:center;justify-content:center"><i class="fas <?= $p['CategoriaIcono'] ?: 'fa-box' ?>"></i></div>
                <?php endif; ?>
                <span style="font-weight:600"><?= htmlspecialchars($p['Nombre']) ?></span>
              </div>
            </td>
            <td data-label="Stock"><?= stockBadge($p['Stock'], $p['StockMinimo']) ?></td>
            <td data-label="P. Venta">$<?= number_format($p['PrecioVenta'], 2) ?></td>
            <td data-label="Ventas"><span class="badge badge-primary"><?= number_format($p['UnidadesVendidas']) ?> uds</span></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($productosCategoria['totalPages'] > 1): ?>
    <?php 
    $q = url('categories', 'ver') . "&cat={$catId}&page="; 
    echo renderPaginacion($page, $productosCategoria['totalPages'], $q);
    ?>
  <?php endif; ?>
</div>

<script>
const CategoriesModule = {
    openForm(c = null) {
        const title = c ? 'Editar Categoría' : 'Nueva Categoría';
        const colorOptions = ['#3b82f6','#ef4444','#10b981','#f59e0b','#8b5cf6','#06b6d4','#f97316','#ec4899','#84cc16','#a855f7'];
        const iconOptions = ['fa-droplet','fa-drumstick-bite','fa-apple-alt','fa-wine-glass','fa-bread-slice','fa-broom','fa-cookie-bite','fa-snowflake','fa-fish','fa-candy-cane','fa-blender','fa-jar','fa-box','fa-tshirt','fa-laptop','fa-tools','fa-plug'];

        let iconsHtml = iconOptions.map(i => `<option value="${i}" ${c&&c.Icono===i?'selected':''}>${i.replace('fa-','')}</option>`).join('');
        let colorsHtml = colorOptions.map(col => `<option value="${col}" ${c&&c.Color===col?'selected':''}>${col}</option>`).join('');

        abrirModal(title, `
        <form onsubmit="CategoriesModule.saveCategory(event, ${c ? c.Id : 0})">
          <div class="form-grid form-grid-2">
            <div class="form-group full">
              <label>Nombre de la Categoría</label>
              <input class="form-control" name="nombre" value="${c?c.Nombre:''}" placeholder="Ej: Lácteos, Bebidas..." required />
            </div>
            <div class="form-group full">
              <label>Descripción</label>
              <textarea class="form-control" name="descripcion" placeholder="Descripción breve de la categoría">${c?c.Descripcion:''}</textarea>
            </div>
            <div class="form-group">
              <label>Ícono (Font Awesome)</label>
              <select class="form-control" name="icono">
                ${iconsHtml}
              </select>
            </div>
            <div class="form-group">
              <label>Color</label>
              <select class="form-control" name="color">
                ${colorsHtml}
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
          </div>
        </form>`);
    },

    saveCategory(e, id) {
        e.preventDefault();
        const fd = new FormData(e.target);
        if (id) fd.append('id', id);
        
        // Compute background color (light version of color)
        const color = fd.get('color');
        fd.append('colorFondo', color + '22');

        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('categories', 'guardar') ?>', { method: 'POST', body: fd })
            .then(r => r.json()).then(res => {
                if(res.success) {
                    showToast(res.message, 'success');
                    cerrarModal();
                    window.location.reload();
                } else showToast(res.message, 'error');
            });
    },

    deleteCategory(id, name, count) {
        abrirModal('Eliminar Categoría', `
            <p>¿Eliminar <strong>${name}</strong>?</p>
            <p style="font-size:12px;color:var(--text-2)">Tiene ${count} productos asociados.</p>
            <div class="modal-footer" style="margin-top:20px">
                <button class="btn btn-secondary" onclick="cerrarModal()">Cancelar</button>
                <button class="btn btn-danger" onclick="CategoriesModule.doDelete(${id})">Eliminar</button>
            </div>
        `, 'modal-sm');
    },

    doDelete(id) {
        const fd = new FormData();
        fd.append('id', id);
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) fd.append('csrf_token', csrfToken.getAttribute('content'));
        
        fetch('<?= url('categories', 'eliminar') ?>', { method: 'POST', body: fd })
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
