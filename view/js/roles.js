/* ============================================================
   ROLES.JS — Gestión de roles y permisos
   ============================================================ */

var _rolesData;
var _modulosData;

(function () {
    var page = document.getElementById('rolesPage');
    if (!page) return;
    _rolesData   = JSON.parse(page.dataset.roles);
    _modulosData = JSON.parse(page.dataset.modulos);
})();

// ── Ver permisos (modal solo lectura) ─────────────────────────────────────

function rolesVerPermisos(id) {
    var rol = _rolesData.find(function (r) { return r.id === id; });
    if (!rol) return;

    var acciones = ['leer', 'crear', 'editar', 'eliminar'];
    var labels   = { leer: 'Leer', crear: 'Crear', editar: 'Editar', eliminar: 'Eliminar' };

    var filas = _modulosData.map(function (mod) {
        var p = rol.permisos[mod.clave] || {};
        var celdas = acciones.map(function (a) {
            var tiene = !!p[a];
            return '<td style="text-align:center">' +
                '<span style="color:' + (tiene ? 'var(--secondary)' : 'var(--border)') + ';font-size:14px">' +
                '<i class="fas ' + (tiene ? 'fa-check-circle' : 'fa-times-circle') + '"></i>' +
                '</span></td>';
        }).join('');
        return '<tr><td style="font-weight:500;font-size:13px">' + mod.nombre + '</td>' + celdas + '</tr>';
    }).join('');

    var encabezados = acciones.map(function (a) {
        return '<th style="text-align:center">' + labels[a] + '</th>';
    }).join('');

    var html =
        '<div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">' +
            '<div style="width:48px;height:48px;border-radius:50%;' +
                        'background:' + rol.color + '20;color:' + rol.color + ';' +
                        'font-size:22px;font-weight:800;display:flex;align-items:center;justify-content:center">' +
                rol.nombre[0].toUpperCase() +
            '</div>' +
            '<div>' +
                '<div style="font-size:18px;font-weight:800">' + _esc(rol.nombre) + '</div>' +
                '<div style="font-size:12px;color:var(--text-2)">' + _esc(rol.descripcion) + '</div>' +
            '</div>' +
        '</div>' +
        '<div class="table-responsive">' +
            '<table class="table" style="font-size:13px">' +
                '<thead><tr><th>Módulo</th>' + encabezados + '</tr></thead>' +
                '<tbody>' + filas + '</tbody>' +
            '</table>' +
        '</div>' +
        '<div style="margin-top:12px;display:flex;justify-content:flex-end">' +
            '<button class="btn btn-primary" onclick="cerrarModal();rolesMostrarFormulario(' + rol.id + ')">' +
                '<i class="fas fa-pen"></i> Editar Permisos' +
            '</button>' +
        '</div>';

    abrirModal('Permisos — ' + _esc(rol.nombre), html, 'modal-lg');
}

// ── Formulario crear / editar ─────────────────────────────────────────────

function rolesMostrarFormulario(id) {
    var rol  = id ? _rolesData.find(function (r) { return r.id === id; }) : null;
    var page = document.getElementById('rolesPage');
    var csrf = page.dataset.csrf;

    var acciones = ['leer', 'crear', 'editar', 'eliminar'];
    var labels   = { leer: 'Leer', crear: 'Crear', editar: 'Editar', eliminar: 'Eliminar' };

    var filas = _modulosData.map(function (mod) {
        var p = (rol && rol.permisos[mod.clave]) ? rol.permisos[mod.clave] : {};
        var todasChecked = acciones.every(function (a) { return !!p[a]; });

        var checkboxes = acciones.map(function (a) {
            return '<td style="text-align:center">' +
                '<input type="checkbox" class="perm-check" name="perm_' + mod.clave + '_' + a + '"' +
                (p[a] ? ' checked' : '') +
                ' style="width:16px;height:16px;cursor:pointer"' +
                ' onchange="roles_syncFila(\'' + mod.clave + '\')" />' +
                '</td>';
        }).join('');

        return '<tr>' +
            '<td style="font-weight:500;font-size:13px">' +
                '<label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0">' +
                    '<input type="checkbox" class="row-check" id="rowCheck_' + mod.clave + '"' +
                    (todasChecked ? ' checked' : '') +
                    ' onchange="roles_toggleFila(\'' + mod.clave + '\', this.checked)"' +
                    ' style="width:15px;height:15px;cursor:pointer" />' +
                    mod.nombre +
                '</label>' +
            '</td>' + checkboxes + '</tr>';
    }).join('');

    var encabezados = acciones.map(function (a) {
        return '<th style="text-align:center;width:80px">' + labels[a] + '</th>';
    }).join('');

    var html =
        '<form onsubmit="rolesGuardar(event)">' +
            '<input type="hidden" name="_csrf" value="' + csrf + '">' +
            '<input type="hidden" name="id" value="' + (id || 0) + '">' +

            '<div class="form-grid form-grid-2" style="margin-bottom:16px">' +
                '<div class="form-group">' +
                    '<label>Nombre del Rol *</label>' +
                    '<input class="form-control" name="nombre" value="' + (rol ? _esc(rol.nombre) : '') + '"' +
                    ' required placeholder="Ej. Gerente" />' +
                '</div>' +
                '<div class="form-group">' +
                    '<label>Color identificador</label>' +
                    '<input type="color" class="form-control" name="color"' +
                    ' value="' + (rol ? rol.color : '#3b82f6') + '"' +
                    ' style="height:40px;padding:4px" />' +
                '</div>' +
                '<div class="form-group full">' +
                    '<label>Descripción</label>' +
                    '<input class="form-control" name="descripcion"' +
                    ' value="' + (rol ? _esc(rol.descripcion) : '') + '"' +
                    ' placeholder="Describe brevemente este rol" />' +
                '</div>' +
            '</div>' +

            '<div style="margin-bottom:12px">' +
                '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">' +
                    '<span style="font-weight:700;font-size:14px"><i class="fas fa-lock"></i> Permisos por Módulo</span>' +
                    '<div style="display:flex;gap:8px">' +
                        '<button type="button" class="btn btn-sm btn-secondary" onclick="roles_setTodo(true)">Marcar todo</button>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger" onclick="roles_setTodo(false)">Desmarcar todo</button>' +
                    '</div>' +
                '</div>' +
                '<div class="table-responsive">' +
                    '<table class="table" style="font-size:12px">' +
                        '<thead><tr><th>Módulo</th>' + encabezados + '</tr></thead>' +
                        '<tbody id="permsTable">' + filas + '</tbody>' +
                    '</table>' +
                '</div>' +
            '</div>' +

            '<div style="display:flex;gap:8px;justify-content:flex-end">' +
                '<button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>' +
                '<button type="submit" class="btn btn-primary">' +
                    '<i class="fas fa-save"></i> ' + (id ? 'Actualizar' : 'Crear') + ' Rol' +
                '</button>' +
            '</div>' +
        '</form>';

    abrirModal(id ? 'Editar Rol — ' + _esc(rol.nombre) : 'Nuevo Rol', html, 'modal-lg');
}

// ── Guardar (crear o actualizar) ──────────────────────────────────────────

function rolesGuardar(event) {
    event.preventDefault();
    var form   = event.target;
    var nombre = form.querySelector('[name=nombre]').value.trim();
    if (!nombre) { showToast('Ingresa el nombre del rol', 'warning'); return; }

    var url  = document.getElementById('rolesPage').dataset.url + '&op=guardar';
    var data = new FormData(form);

    fetch(url, { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.ok) {
                cerrarModal();
                showToast(json.msg, 'success');
                setTimeout(function () { window.location.reload(); }, 700);
            } else {
                showToast(json.msg || 'Error al guardar', 'error');
            }
        })
        .catch(function () { showToast('Error de conexión', 'error'); });
}

// ── Eliminar ──────────────────────────────────────────────────────────────

function rolesEliminar(id, nombre) {
    if (!confirm('¿Eliminar el rol "' + nombre + '"?\n\nEsta acción no se puede deshacer.')) return;

    var page = document.getElementById('rolesPage');
    var data = new FormData();
    data.append('_csrf', page.dataset.csrf);
    data.append('id', id);

    fetch(page.dataset.url + '&op=eliminar', { method: 'POST', body: data })
        .then(function (r) { return r.json(); })
        .then(function (json) {
            if (json.ok) {
                showToast(json.msg, 'success');
                setTimeout(function () { window.location.reload(); }, 700);
            } else {
                showToast(json.msg || 'Error al eliminar', 'error');
            }
        })
        .catch(function () { showToast('Error de conexión', 'error'); });
}

// ── Helpers de tabla de permisos ──────────────────────────────────────────

function roles_toggleFila(clave, checked) {
    ['leer', 'crear', 'editar', 'eliminar'].forEach(function (a) {
        var cb = document.querySelector('input[name="perm_' + clave + '_' + a + '"]');
        if (cb) cb.checked = checked;
    });
}

function roles_syncFila(clave) {
    var todas = ['leer', 'crear', 'editar', 'eliminar'].every(function (a) {
        var cb = document.querySelector('input[name="perm_' + clave + '_' + a + '"]');
        return cb && cb.checked;
    });
    var rc = document.getElementById('rowCheck_' + clave);
    if (rc) rc.checked = todas;
}

function roles_setTodo(checked) {
    document.querySelectorAll('.perm-check, .row-check').forEach(function (cb) {
        cb.checked = checked;
    });
}

// ── Utilidad de escape HTML para strings en atributos ─────────────────────

function _esc(str) {
    return (str || '').replace(/&/g, '&amp;')
                      .replace(/</g, '&lt;')
                      .replace(/>/g, '&gt;')
                      .replace(/"/g, '&quot;');
}
