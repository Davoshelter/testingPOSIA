/* ============================================================
   CONFIG.JS — Módulo de Configuración del Sistema
   ============================================================ */
(function () {
    'use strict';

    function _page()  { return document.getElementById('configPage'); }
    function _base()  { return _page().dataset.url; }
    function _csrf()  { return _page().dataset.csrf; }

    // ── Comunicación AJAX ──────────────────────────────────────────────────

    function _post(op, data) {
        data.append('_csrf', _csrf());
        return fetch(_base() + '&op=' + op, { method: 'POST', body: data })
            .then(function (r) { return r.json(); });
    }

    function cfgFormAjax(e, op) {
        e.preventDefault();
        var btn       = e.target.querySelector('[type=submit]');
        var lblOrig   = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...'; }
        _post(op, new FormData(e.target))
            .then(function (res) { showToast(res.msg, res.ok ? 'success' : 'error'); })
            .catch(function ()   { showToast('Error de conexión', 'error'); })
            .finally(function () { if (btn) { btn.disabled = false; btn.innerHTML = lblOrig; } });
    }
    window.cfgFormAjax = cfgFormAjax;

    function _postSimple(op, params) {
        var fd = new FormData();
        Object.keys(params).forEach(function (k) { fd.append(k, params[k]); });
        return _post(op, fd);
    }

    // ── Logo ───────────────────────────────────────────────────────────────

    var _pendingLogoFile = null;

    window.cfgLogoAbrir = function (input) {
        var file = input.files[0];
        if (!file) return;
        _pendingLogoFile = file;
        var isPng = file.type === 'image/png';
        var warn  = isPng ? '' :
            '<div style="background:#fef9c3;border:1px solid #fde68a;border-radius:var(--radius);padding:10px 12px;margin-bottom:14px;font-size:12px;color:#92400e;display:flex;gap:8px;align-items:flex-start">' +
            '<i class="fas fa-triangle-exclamation" style="color:#d97706;flex-shrink:0;margin-top:1px"></i>' +
            '<div><b>Recomendado: PNG con fondo transparente.</b><br>El archivo seleccionado es <b>' + (file.type || 'desconocido') + '</b>. Para mejor resultado en PDFs usa un PNG con fondo transparente.</div></div>';

        var opciones = [
            ['80',  'Pequeño',  'Recibos térmicos',      'fa-compress'],
            ['150', 'Mediano',  'Uso general',            'fa-balance-scale'],
            ['220', 'Grande',   'PDFs de alta calidad',  'fa-expand'],
        ];
        var cards = opciones.map(function (o) {
            return '<div onclick="cfgLogoProcesar(' + o[0] + ')" style="cursor:pointer;border:2px solid var(--border);border-radius:var(--radius);padding:12px 8px;text-align:center;transition:border-color .15s,background .15s" ' +
                   'onmouseover="this.style.borderColor=\'var(--primary)\';this.style.background=\'var(--primary-l)\'" ' +
                   'onmouseout="this.style.borderColor=\'var(--border)\';this.style.background=\'\'">' +
                   '<i class="fas ' + o[3] + '" style="font-size:20px;color:var(--primary);margin-bottom:6px;display:block"></i>' +
                   '<div style="font-weight:700;font-size:13px">' + o[1] + '</div>' +
                   '<div style="font-size:11px;color:var(--primary);font-weight:600">' + o[0] + 'px</div>' +
                   '<div style="font-size:10px;color:var(--text-3);margin-top:2px">' + o[2] + '</div></div>';
        }).join('');

        var html = warn +
            '<p style="font-size:13px;margin-bottom:14px;color:var(--text-2)">Elige la resolución:</p>' +
            '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px">' + cards + '</div>' +
            '<div style="display:flex;justify-content:flex-end;margin-top:16px">' +
            '<button class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button></div>';

        abrirModal('<i class="fas fa-image"></i> Configurar Logo', html, 'modal-md');
    };

    window.cfgLogoProcesar = function (maxSize) {
        cerrarModal();
        var file = _pendingLogoFile;
        if (!file) return;
        _pendingLogoFile = null;
        var reader = new FileReader();
        reader.onload = function (ev) {
            var img = new Image();
            img.onload = function () {
                var w = img.width, h = img.height;
                if (w > maxSize || h > maxSize) {
                    var ratio = Math.min(maxSize / w, maxSize / h);
                    w = Math.round(w * ratio);
                    h = Math.round(h * ratio);
                }
                var canvas = document.createElement('canvas');
                canvas.width = w; canvas.height = h;
                var ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, w, h);
                ctx.drawImage(img, 0, 0, w, h);

                canvas.toBlob(function (blob) {
                    var fd = new FormData();
                    fd.append('logo', blob, 'logo.png');
                    _post('guardar-logo', fd)
                        .then(function (res) {
                            if (res.ok) {
                                document.getElementById('cfgLogoPreview').innerHTML =
                                    '<img src="' + res.logoUrl + '" style="width:100%;height:100%;object-fit:cover" alt="Logo">';
                                var btnQuitar = document.getElementById('cfgLogoBtnQuitar');
                                if (btnQuitar) btnQuitar.style.display = '';
                                // Actualizar logoUrl en data-config para previews
                                var page = document.getElementById('configPage');
                                if (page) {
                                    var cfg = JSON.parse(page.dataset.config);
                                    cfg.logoUrl = res.logoUrl;
                                    page.dataset.config = JSON.stringify(cfg);
                                }
                            }
                            showToast(res.msg, res.ok ? 'success' : 'error');
                        })
                        .catch(function () { showToast('Error al guardar el logo', 'error'); });
                }, 'image/png');
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    };

    window.cfgLogoQuitar = function () {
        _postSimple('quitar-logo', {})
            .then(function (res) {
                if (res.ok) {
                    var page   = document.getElementById('configPage');
                    var cfg    = page ? JSON.parse(page.dataset.config) : {};
                    var prevEl = document.getElementById('cfgLogoPreview');
                    if (prevEl) prevEl.innerHTML = cfg.inicial || 'E';
                    var btnQuitar = document.getElementById('cfgLogoBtnQuitar');
                    if (btnQuitar) btnQuitar.style.display = 'none';
                    if (page) {
                        cfg.logoUrl = '';
                        page.dataset.config = JSON.stringify(cfg);
                    }
                }
                showToast(res.msg, res.ok ? 'success' : 'error');
            })
            .catch(function () { showToast('Error al quitar el logo', 'error'); });
    };

    // ── Plantillas ─────────────────────────────────────────────────────────

    window.cfgPreviewPlantilla = function (tipo, id) {
        var cfg     = JSON.parse(document.getElementById('configPage').dataset.config);
        var activa  = tipo === 'recibo' ? cfg.tplRecibo : cfg.tplCotizacion;
        var esActiva = activa === id;

        var nombresRecibo = { T1:'Clásico', T2:'Ejecutivo', T3:'Minimalista', T4:'Institucional', T5:'Formal', T6:'Acento Lateral' };
        var nombresCot    = { T1:'Formal', T2:'Elegante Oscuro', T3:'Minimalista', T4:'Coral Profesional', T5:'Tech Pro', T6:'Premium Dorado' };
        var nombre = (tipo === 'recibo' ? nombresRecibo : nombresCot)[id] || id;

        var preview = tipo === 'recibo' ? cfgMockRecibo(id, cfg) : cfgMockCotizacion(id, cfg);
        var tipoLabel = tipo === 'recibo' ? 'Recibo de Venta' : 'Cotización';

        var html =
            '<p style="font-size:12px;color:var(--text-3);margin:0 0 12px">Vista previa con datos de ejemplo</p>' +
            '<div style="background:#f8fafc;border:1px solid var(--border);border-radius:var(--radius);padding:16px;max-height:58vh;overflow-y:auto">' + preview + '</div>' +
            '<div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px">' +
                '<span style="font-size:12px;' + (esActiva ? 'color:var(--secondary);font-weight:600' : 'color:var(--text-3)') + '">' +
                    (esActiva ? '<i class="fas fa-check-circle"></i> Plantilla actualmente activa' : 'No seleccionada') +
                '</span>' +
                '<div style="display:flex;gap:8px">' +
                    '<button class="btn btn-secondary" onclick="cerrarModal()">Cerrar</button>' +
                    (!esActiva
                        ? '<button class="btn btn-primary" onclick="cerrarModal();cfgSeleccionarDesdePrev(\'' + tipo + '\',\'' + id + '\')">' +
                          '<i class="fas fa-check"></i> Seleccionar esta plantilla</button>'
                        : '') +
                '</div>' +
            '</div>';

        abrirModal('<i class="fas fa-eye"></i> ' + tipoLabel + ' — ' + nombre, html, 'modal-lg');
    };

    window.cfgSeleccionarDesdePrev = function (tipo, id) {
        var op = tipo === 'recibo' ? 'guardar-plantilla-recibo' : 'guardar-plantilla-cotizacion';
        _postSimple(op, { plantilla: id })
            .then(function (res) {
                showToast(res.msg, res.ok ? 'success' : 'error');
                if (!res.ok) return;

                // Actualizar data-config
                var page = document.getElementById('configPage');
                var cfg  = JSON.parse(page.dataset.config);
                if (tipo === 'recibo') cfg.tplRecibo = id;
                else cfg.tplCotizacion = id;
                page.dataset.config = JSON.stringify(cfg);

                // Refrescar tarjetas del grid correspondiente
                var gridId = tipo === 'recibo' ? 'tplGridRecibo' : 'tplGridCotizacion';
                var grid   = document.getElementById(gridId);
                if (!grid) return;
                grid.querySelectorAll('.tpl-card').forEach(function (card) {
                    var esEsta = card.dataset.tpl === id;
                    card.classList.toggle('selected', esEsta);
                    var badge = card.querySelector('.tpl-active-badge');
                    if (badge) badge.style.display = esEsta ? 'inline-block' : 'none';
                    var btn = card.querySelector('.tpl-preview-btn');
                    if (btn) {
                        btn.className = 'btn btn-sm tpl-preview-btn ' + (esEsta ? 'btn-outline-primary' : 'btn-secondary');
                        btn.innerHTML = '<i class="fas fa-eye"></i> ' + (esEsta ? 'Ver preview' : 'Ver y elegir');
                    }
                });
            })
            .catch(function () { showToast('Error al guardar plantilla', 'error'); });
    };

    // ── Métodos de Pago ────────────────────────────────────────────────────

    window.cfgMetodoToggle = function (id, activo, checkbox) {
        _postSimple('toggle-metodo-pago', { id: id, activo: activo ? '1' : '0' })
            .then(function (res) {
                if (!res.ok) {
                    showToast(res.msg, 'error');
                    checkbox.checked = !activo;
                    return;
                }
                var span = checkbox.parentElement.querySelector('span');
                if (span) {
                    span.textContent = activo ? 'Activo' : 'Inactivo';
                    span.style.color  = activo ? 'var(--secondary)' : 'var(--text-3)';
                }
            })
            .catch(function () {
                showToast('Error al actualizar', 'error');
                checkbox.checked = !activo;
            });
    };

    window.cfgAbrirModalMetodo = function (btn) {
        var m = JSON.parse(btn.dataset.metodo);
        var campos = '<input type="hidden" name="Id" value="' + m.Id + '">' +
            '<div class="form-group"><label>Nombre</label>' +
            '<input class="form-control" name="Nombre" value="' + _esc(m.Nombre) + '" required></div>';

        if (m.Clave === 'transferencia') {
            campos += _campo('Banco', 'Banco', m.Banco) +
                      _campo('NombreCuenta', 'Nombre de Cuenta', m.NombreCuenta) +
                      _campo('NumeroCuenta', 'Número de Cuenta', m.NumeroCuenta) +
                      _campo('Titular', 'Titular', m.Titular);
        }

        if (m.Clave === 'qr') {
            campos += _campo('Titular', 'Titular / Cuenta', m.Titular) + _campoQR(m);
        }

        var html = '<form id="frmMetodoPago" onsubmit="cfgGuardarMetodo(event)">' +
            campos +
            '<div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">' +
            '<button type="button" class="btn btn-cancel" onclick="cerrarModal()">Cancelar</button>' +
            '<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>' +
            '</div></form>';

        abrirModal('Editar: ' + m.Nombre, html, 'modal-sm');
    };

    function _campo(name, label, valor) {
        return '<div class="form-group"><label>' + label + '</label>' +
               '<input class="form-control" name="' + name + '" value="' + _esc(valor || '') + '"></div>';
    }

    function _campoQR(m) {
        var preview = m.ImagenQR
            ? '<div style="margin-bottom:8px" id="qrPreviewExistente">' +
              '<img src="' + m.ImagenQR + '" style="max-height:100px;border-radius:8px;border:1px solid var(--border)" alt="QR"><br>' +
              '<button type="button" class="btn btn-sm btn-outline-danger" style="margin-top:4px" onclick="cfgQRQuitarExistente()">' +
              '<i class="fas fa-trash"></i> Eliminar QR actual</button></div>'
            : '';
        return '<div class="form-group"><label>Imagen QR</label>' + preview +
               '<input type="file" accept="image/*" onchange="cfgQRPreview(this)">' +
               '<input type="hidden" name="qr_accion" id="qrAccion" value="mantener">' +
               '<input type="hidden" name="qr_nueva"  id="qrNueva"  value="">' +
               '<div id="qrPreviewNuevo" style="margin-top:8px;display:none">' +
               '<img id="qrPreviewImg" style="max-height:100px;border-radius:8px;border:1px solid var(--border)" alt="QR nuevo"></div></div>';
    }

    window.cfgQRPreview = function (input) {
        var file = input.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('qrNueva').value = e.target.result;
            document.getElementById('qrAccion').value = 'actualizar';
            document.getElementById('qrPreviewImg').src = e.target.result;
            document.getElementById('qrPreviewNuevo').style.display = '';
        };
        reader.readAsDataURL(file);
    };

    window.cfgQRQuitarExistente = function () {
        document.getElementById('qrAccion').value = 'quitar';
        var prev = document.getElementById('qrPreviewExistente');
        if (prev) prev.style.opacity = '0.3';
        showToast('QR se eliminará al guardar', 'info');
    };

    window.cfgGuardarMetodo = function (e) {
        e.preventDefault();
        var fd = new FormData(e.target);
        _post('guardar-metodo-pago', fd)
            .then(function (res) {
                showToast(res.msg, res.ok ? 'success' : 'error');
                if (res.ok) cerrarModal();
            })
            .catch(function () { showToast('Error al guardar', 'error'); });
    };

    // ── WhatsApp tokens ────────────────────────────────────────────────────

    window.cfgInsertarToken = function (token) {
        var ta = document.getElementById('cfgWaMsg');
        if (!ta) return;
        var ini = ta.selectionStart;
        var fin = ta.selectionEnd;
        ta.value = ta.value.substring(0, ini) + token + ta.value.substring(fin);
        ta.selectionStart = ta.selectionEnd = ini + token.length;
        ta.focus();
    };

    // ── Seguridad de la cuenta ─────────────────────────────────────────────

    window.cfgCambiarPassword = function (e) {
        e.preventDefault();
        var form     = e.target;
        var nueva    = form.querySelector('[name=nueva_password]').value;
        var confirmar = form.querySelector('[name=confirmar_password]').value;
        if (nueva !== confirmar) {
            showToast('Las contraseñas no coinciden', 'warning');
            return;
        }
        cfgFormAjax(e, 'cambiar-password');
    };

    // ── Utilidad interna ───────────────────────────────────────────────────

    function _esc(str) {
        return String(str || '').replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;');
    }

}());
