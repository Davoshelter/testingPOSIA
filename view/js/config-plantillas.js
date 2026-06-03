/* ============================================================
   CONFIG-PLANTILLAS.JS — Generadores de vista previa para el
   selector de plantillas de Recibo y Cotización.
   Requiere: config.js (cargado después de este archivo)
   ============================================================ */

(function () {
    'use strict';

    // ── Helpers locales ───────────────────────────────────────────────────────

    function _hoy() {
        var d = new Date();
        return d.getFullYear() + '-' +
               String(d.getMonth() + 1).padStart(2, '0') + '-' +
               String(d.getDate()).padStart(2, '0');
    }

    function _bs(usd, cfg) {
        return (cfg.simbolo || 'Bs.') + ' ' + (usd * (cfg.tipoCambio || 9.35)).toFixed(2);
    }

    function _logo(cfg, style) {
        return cfg.logoUrl
            ? '<img src="' + cfg.logoUrl + '" style="' + style + '" alt="Logo">'
            : '';
    }

    function _wide(inner) {
        return '<div style="max-width:440px;margin:0 auto;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;font-family:sans-serif;font-size:12px">' + inner + '</div>';
    }

    // ── Mock Recibo ───────────────────────────────────────────────────────────

    window.cfgMockRecibo = function (id, cfg) {
        var items = [
            { name: 'Cable HDMI 4K Ugreen 3m',       qty: 2, price: 12.00, sub: 24.00  },
            { name: 'Auriculares JBL Tune 770NC',      qty: 1, price: 128.00, sub: 128.00 },
            { name: 'Hub USB-C 7 en 1 Anker 555',     qty: 1, price: 38.00, sub: 38.00  },
        ];
        var sub = 190.00, disc = 5, discAmt = 9.50;
        var tax   = +((sub - discAmt) * ((cfg.iva || 13) / 100)).toFixed(2);
        var total = +(sub - discAmt + tax).toFixed(2);

        var logoMd   = _logo(cfg, 'width:48px;height:48px;object-fit:contain;border-radius:6px;background:#fff;padding:2px;display:block;margin:0 auto 8px');
        var logoSide = _logo(cfg, 'width:44px;height:44px;object-fit:contain;border-radius:6px;flex-shrink:0');

        var tbody = items.map(function (i) {
            return '<tr>' +
                '<td style="font-size:12px;padding:6px 8px;border-bottom:1px solid #e2e8f0;word-break:break-word">' + i.name + '</td>' +
                '<td style="font-size:12px;padding:6px;text-align:center;border-bottom:1px solid #e2e8f0;white-space:nowrap;color:#64748b">' + i.qty + '</td>' +
                '<td style="font-size:12px;padding:6px 8px;text-align:right;border-bottom:1px solid #e2e8f0;white-space:nowrap;color:#64748b">' + _bs(i.price, cfg) + '</td>' +
                '<td style="font-size:12px;padding:6px 8px;text-align:right;border-bottom:1px solid #e2e8f0;white-space:nowrap;font-weight:700">' + _bs(i.sub, cfg) + '</td>' +
                '</tr>';
        }).join('');

        var thead = '<thead><tr style="background:{hBg}">' +
            '<th style="text-align:left;padding:6px 8px;font-size:10px;font-weight:700;color:{hCol}">PRODUCTO</th>' +
            '<th style="text-align:center;padding:6px;font-size:10px;font-weight:700;color:{hCol}">CANT</th>' +
            '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:700;color:{hCol}">P.U.</th>' +
            '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:700;color:{hCol}">SUBT.</th>' +
            '</tr></thead>';

        function tbl(hBg, hCol) {
            return '<table style="width:100%;border-collapse:collapse;margin-bottom:10px">' +
                   '<colgroup><col/><col style="width:28px"/><col style="width:64px"/><col style="width:64px"/></colgroup>' +
                   thead.replace(/{hBg}/g, hBg).replace(/{hCol}/g, hCol) +
                   '<tbody>' + tbody + '</tbody></table>';
        }

        function totales(totalBgStyle, totalTextStyle) {
            return '<div style="display:flex;justify-content:flex-end"><div style="min-width:200px">' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;padding:2px 0;color:#64748b"><span>Subtotal:</span><span>' + _bs(sub, cfg) + '</span></div>' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;padding:2px 0;color:#475569"><span>Descuento (' + disc + '%):</span><span>-' + _bs(discAmt, cfg) + '</span></div>' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;padding:2px 0;color:#64748b"><span>IVA (' + cfg.iva + '%):</span><span>' + _bs(tax, cfg) + '</span></div>' +
                '<div style="' + totalBgStyle + ';display:flex;justify-content:space-between;padding:7px 0;font-size:16px;font-weight:900;margin-top:6px">' +
                '<span' + (totalTextStyle ? ' style="' + totalTextStyle + '"' : '') + '>TOTAL</span>' +
                '<span' + (totalTextStyle ? ' style="' + totalTextStyle + '"' : '') + '>' + _bs(total, cfg) + '</span></div>' +
                '</div></div>';
        }

        if (id === 'T1') return _wide(
            '<div style="background:#0f172a;color:#fff;padding:16px;text-align:center">' +
                logoMd +
                '<div style="font-size:16px;font-weight:800;letter-spacing:.8px">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.6;margin-top:2px">' + cfg.razonSocial + ' · RUC: ' + cfg.ruc + '</div>' +
                '<div style="font-size:10px;opacity:.5">' + cfg.direccion + ', ' + cfg.ciudad + ' · Tel: ' + cfg.telefono + '</div>' +
            '</div>' +
            '<div style="padding:12px 14px">' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:10px">' +
                    '<span style="color:#64748b">Factura: <b style="color:#0f172a">F-001-0043</b></span>' +
                    '<span style="color:#64748b">Cajero: <b style="color:#0f172a">Ana López</b></span>' +
                '</div>' +
                '<div style="border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;padding:7px 10px;margin-bottom:10px">' +
                    '<div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CLIENTE</div>' +
                    '<div style="font-size:13px;font-weight:700">Juan Pérez García</div>' +
                '</div>' +
                tbl('#f1f5f9', '#475569') +
                totales('border-top:2px solid #0f172a;border-bottom:2px solid #0f172a', '') +
                '<div style="margin-top:10px;font-size:11.5px;color:#64748b;padding-top:8px;border-top:1px solid #e2e8f0"><b>Método:</b> Efectivo</div>' +
                '<div style="text-align:center;font-size:10px;color:#64748b;margin-top:8px">' + (cfg.msgRecibo || '') + '</div>' +
            '</div>'
        );

        if (id === 'T2') return _wide(
            '<div style="background:#1e293b;color:#fff;padding:14px 18px;display:flex;align-items:center;gap:12px">' +
                (logoSide ? logoSide : '') +
                '<div style="flex:1;min-width:0">' +
                    '<div style="font-size:14px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                    '<div style="font-size:10px;opacity:.55;margin-top:2px">' + cfg.direccion + ', ' + cfg.ciudad + '</div>' +
                '</div>' +
                '<div style="text-align:right;flex-shrink:0;padding-left:12px;border-left:1px solid rgba(255,255,255,.15)">' +
                    '<div style="font-size:9px;opacity:.5">FACTURA</div>' +
                    '<div style="font-size:16px;font-weight:900">F-001-0043</div>' +
                    '<div style="font-size:10px;opacity:.5">' + _hoy() + '</div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:12px 14px">' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">' +
                    '<div style="background:#f8fafc;border-radius:5px;padding:7px 10px;border-top:3px solid #334155"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CAJERO</div><div style="font-size:12px;font-weight:700">Ana López</div></div>' +
                    '<div style="background:#f8fafc;border-radius:5px;padding:7px 10px;border-top:3px solid #334155"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CLIENTE</div><div style="font-size:12px;font-weight:700">Juan Pérez</div></div>' +
                '</div>' +
                tbl('#1e293b', '#94a3b8') +
                totales('background:#1e293b;color:#fff;border-radius:6px;padding:10px 12px', 'color:#fff') +
                '<div style="text-align:center;font-size:10px;color:#64748b;margin-top:10px">' + (cfg.msgRecibo || '') + '</div>' +
            '</div>'
        );

        if (id === 'T3') return _wide(
            '<div style="padding:16px 18px 12px;border-bottom:3px solid #0f172a;display:flex;justify-content:space-between;align-items:flex-end">' +
                '<div style="display:flex;align-items:center;gap:10px">' +
                    (logoSide ? logoSide : '') +
                    '<div><div style="font-size:18px;font-weight:900;letter-spacing:.5px">' + cfg.nombre.toUpperCase() + '</div>' +
                    '<div style="font-size:10px;color:#64748b;margin-top:2px">' + cfg.razonSocial + '</div></div>' +
                '</div>' +
                '<div style="text-align:right"><div style="font-size:10px;color:#94a3b8">FACTURA</div>' +
                '<div style="font-size:20px;font-weight:900;color:#334155">F-001-0043</div>' +
                '<div style="font-size:10px;color:#64748b">' + _hoy() + '</div></div>' +
            '</div>' +
            '<div style="padding:12px 18px">' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;color:#64748b;margin-bottom:12px">' +
                    '<span>Cliente: <b style="color:#0f172a">Juan Pérez García</b></span>' +
                    '<span>Cajero: <b style="color:#0f172a">Ana López</b></span>' +
                '</div>' +
                tbl('#f1f5f9', '#475569') +
                '<div style="display:flex;justify-content:space-between;font-size:12px;padding:2px 0;color:#64748b"><span>Subtotal:</span><span>' + _bs(sub, cfg) + '</span></div>' +
                '<div style="display:flex;justify-content:space-between;font-size:12px;padding:2px 0"><span>Descuento:</span><span>-' + _bs(discAmt, cfg) + '</span></div>' +
                '<div style="display:flex;justify-content:space-between;font-size:21px;font-weight:900;padding:9px 0;border-top:3px solid #0f172a;margin-top:8px"><span>TOTAL</span><span>' + _bs(total, cfg) + '</span></div>' +
                '<div style="text-align:center;font-size:10px;color:#64748b;margin-top:10px">' + (cfg.msgRecibo || '') + '</div>' +
            '</div>'
        );

        if (id === 'T4') return _wide(
            '<div style="background:#1e293b;color:#fff;padding:14px 18px;text-align:center">' +
                logoMd +
                '<div style="font-size:15px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.6;margin-top:2px">' + cfg.razonSocial + ' · RUC: ' + cfg.ruc + '</div>' +
            '</div>' +
            '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;border-bottom:1px solid #e2e8f0">' +
                '<div style="padding:8px 10px;border-right:1px solid #e2e8f0"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">N° FACTURA</div><div style="font-size:12px;font-weight:800">F-001-0043</div><div style="font-size:10px;color:#64748b">' + _hoy() + '</div></div>' +
                '<div style="padding:8px 10px;border-right:1px solid #e2e8f0"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CLIENTE</div><div style="font-size:12px;font-weight:700">Juan Pérez</div></div>' +
                '<div style="padding:8px 10px"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CAJERO</div><div style="font-size:12px;font-weight:700">Ana López</div></div>' +
            '</div>' +
            '<div style="padding:10px 14px">' +
                '<table style="width:100%;border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:10px">' +
                '<colgroup><col/><col style="width:28px"/><col style="width:64px"/><col style="width:64px"/></colgroup>' +
                '<thead><tr style="background:#334155;color:#fff">' +
                '<th style="text-align:left;padding:6px 8px;font-size:10px;font-weight:600">DESCRIPCIÓN</th>' +
                '<th style="text-align:center;padding:6px;font-size:10px;font-weight:600">CANT</th>' +
                '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:600">P.U.</th>' +
                '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:600">SUBT.</th></tr></thead>' +
                '<tbody>' + items.map(function (i) {
                    return '<tr><td style="font-size:12px;padding:6px 8px;border:1px solid #e2e8f0;word-break:break-word">' + i.name + '</td>' +
                    '<td style="font-size:12px;padding:6px;text-align:center;border:1px solid #e2e8f0">' + i.qty + '</td>' +
                    '<td style="font-size:12px;padding:6px 8px;text-align:right;border:1px solid #e2e8f0">' + _bs(i.price, cfg) + '</td>' +
                    '<td style="font-size:12px;padding:6px 8px;text-align:right;border:1px solid #e2e8f0;font-weight:700">' + _bs(i.sub, cfg) + '</td></tr>';
                }).join('') + '</tbody></table>' +
                '<div style="display:grid;grid-template-columns:1fr auto;gap:10px;align-items:start">' +
                    '<div style="font-size:11.5px;color:#64748b;padding-top:4px"><b>Pago:</b> Efectivo</div>' +
                    '<div style="min-width:180px;border:1px solid #e2e8f0;border-radius:5px;overflow:hidden">' +
                        '<div style="padding:5px 10px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;font-size:11px;color:#64748b"><span>Subtotal</span><span>' + _bs(sub, cfg) + '</span></div>' +
                        '<div style="padding:5px 10px;border-bottom:1px solid #e2e8f0;display:flex;justify-content:space-between;font-size:11px;color:#64748b"><span>IVA</span><span>' + _bs(tax, cfg) + '</span></div>' +
                        '<div style="padding:7px 10px;display:flex;justify-content:space-between;font-size:14px;font-weight:900;background:#334155;color:#fff"><span>TOTAL</span><span>' + _bs(total, cfg) + '</span></div>' +
                    '</div>' +
                '</div>' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:14px;padding-top:10px;border-top:1px solid #e2e8f0">' +
                    '<div style="border-top:1px solid #94a3b8;padding-top:4px;text-align:center;font-size:10px;color:#94a3b8">Firma del Cliente</div>' +
                    '<div style="border-top:1px solid #94a3b8;padding-top:4px;text-align:center;font-size:10px;color:#94a3b8">Firma del Cajero</div>' +
                '</div>' +
            '</div>'
        );

        if (id === 'T5') return _wide(
            '<div style="background:#334155;color:#fff;padding:14px 18px">' +
                '<div style="text-align:center;margin-bottom:8px">' +
                    (logoSide ? logoSide : '') +
                    '<div style="font-size:15px;font-weight:800;margin-top:' + (cfg.logoUrl ? '6px' : '0') + '">' + cfg.nombre.toUpperCase() + '</div>' +
                    '<div style="font-size:10px;opacity:.6;margin-top:2px">' + cfg.razonSocial + ' · RUC: ' + cfg.ruc + '</div>' +
                '</div>' +
                '<div style="display:grid;grid-template-columns:1fr 1fr 1fr;border-top:1px solid rgba(255,255,255,.15);padding-top:7px;text-align:center">' +
                    '<div style="padding:0 6px;border-right:1px solid rgba(255,255,255,.15)"><div style="font-size:9px;opacity:.5">FACTURA N°</div><div style="font-size:14px;font-weight:800">F-001-0043</div></div>' +
                    '<div style="padding:0 6px;border-right:1px solid rgba(255,255,255,.15)"><div style="font-size:9px;opacity:.5">FECHA</div><div style="font-size:11px;font-weight:600">' + _hoy() + '</div></div>' +
                    '<div style="padding:0 6px"><div style="font-size:9px;opacity:.5">CAJERO</div><div style="font-size:12px;font-weight:700">Ana López</div></div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:12px 14px">' +
                '<div style="background:#f8fafc;border-radius:5px;padding:8px 12px;margin-bottom:10px"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CLIENTE</div><div style="font-size:13px;font-weight:700">Juan Pérez García</div></div>' +
                tbl('#334155', '#fff') +
                totales('background:#334155;color:#fff;border-radius:6px;padding:10px 12px', 'color:#fff') +
                '<div style="text-align:center;font-size:10px;color:#64748b;margin-top:10px">' + (cfg.msgRecibo || '') + '</div>' +
            '</div>'
        );

        // T6: Acento Lateral
        return _wide(
            '<div style="background:#f8fafc;padding:14px 18px;border-bottom:1px solid #e2e8f0;border-left:5px solid #475569;display:flex;align-items:center;justify-content:space-between;gap:10px">' +
                '<div style="display:flex;align-items:center;gap:10px">' +
                    (logoSide ? logoSide : '') +
                    '<div><div style="font-size:14px;font-weight:800;color:#0f172a">' + cfg.nombre.toUpperCase() + '</div>' +
                    '<div style="font-size:10px;color:#64748b">' + cfg.razonSocial + '</div>' +
                    '<div style="font-size:10px;color:#64748b">' + cfg.direccion + ', ' + cfg.ciudad + '</div></div>' +
                '</div>' +
                '<div style="text-align:right">' +
                    '<div style="font-size:9px;color:#94a3b8">FACTURA</div>' +
                    '<div style="font-size:16px;font-weight:900;color:#334155">F-001-0043</div>' +
                    '<div style="font-size:10px;color:#64748b">' + _hoy() + '</div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:12px 14px">' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px">' +
                    '<div style="border-left:3px solid #475569;background:#f8fafc;padding:6px 10px"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CLIENTE</div><div style="font-size:12px;font-weight:700">Juan Pérez</div></div>' +
                    '<div style="border-left:3px solid #475569;background:#f8fafc;padding:6px 10px"><div style="font-size:9px;font-weight:700;color:#94a3b8;margin-bottom:2px">CAJERO</div><div style="font-size:12px;font-weight:700">Ana López</div></div>' +
                '</div>' +
                '<table style="width:100%;border-collapse:collapse;margin-bottom:10px">' +
                '<colgroup><col/><col style="width:28px"/><col style="width:64px"/><col style="width:64px"/></colgroup>' +
                '<thead><tr style="background:#f1f5f9;border-bottom:2px solid #475569">' +
                '<th style="text-align:left;padding:6px 8px;font-size:10px;font-weight:700;color:#475569">PRODUCTO</th>' +
                '<th style="text-align:center;padding:6px;font-size:10px;font-weight:700;color:#475569">CANT</th>' +
                '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:700;color:#475569">P.U.</th>' +
                '<th style="text-align:right;padding:6px 8px;font-size:10px;font-weight:700;color:#475569">SUBT.</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="border-left:3px solid #475569;padding:0 8px 0 10px">' +
                    '<div style="border-top:2px solid #334155;display:flex;justify-content:space-between;font-size:16px;font-weight:900;padding-top:6px">' +
                    '<span>TOTAL</span><span>' + _bs(total, cfg) + '</span></div>' +
                '</div>' +
                '<div style="text-align:center;font-size:10px;color:#64748b;margin-top:10px">' + (cfg.msgRecibo || '') + '</div>' +
            '</div>'
        );
    };

    // ── Mock Cotización ───────────────────────────────────────────────────────

    window.cfgMockCotizacion = function (id, cfg) {
        var items = [
            { name: 'DJI Mini 4 Pro Drone 4K/60fps',         qty: 1, precio: 920.00, desc: 0,  sub: 920.00  },
            { name: 'Batería Inteligente DJI Mini 4 Pro',     qty: 2, precio: 82.00,  desc: 0,  sub: 164.00  },
            { name: 'Control Remoto DJI RC2 con Pantalla',    qty: 1, precio: 250.00, desc: 5,  sub: 237.50  },
        ];
        var total  = 1321.50;
        var sym    = cfg.simbolo || 'Bs.';
        var rate   = cfg.tipoCambio || 9.35;
        var totalBs = (total * rate).toFixed(2);

        var tbody = items.map(function (i, idx) {
            return '<tr style="background:' + (idx % 2 === 0 ? '#f8fafc' : '#fff') + '">' +
                '<td style="padding:5px 8px;border-bottom:1px solid #e2e8f0">' + i.name + '</td>' +
                '<td style="text-align:center;padding:5px 8px;border-bottom:1px solid #e2e8f0">' + i.qty + '</td>' +
                '<td style="text-align:right;padding:5px 8px;border-bottom:1px solid #e2e8f0">$' + i.precio.toFixed(2) + '</td>' +
                '<td style="text-align:right;padding:5px 8px;border-bottom:1px solid #e2e8f0;font-weight:600">$' + i.sub.toFixed(2) + '</td>' +
                '</tr>';
        }).join('');

        var logo = _logo(cfg, 'height:36px;object-fit:contain;display:block;margin-bottom:6px');

        // T1: Formal — azul + naranja
        if (id === 'T1') return (
            '<div style="font-family:sans-serif;font-size:12px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">' +
            '<div style="background:#2563eb;color:#fff;padding:16px 20px;display:flex;justify-content:space-between;align-items:flex-start">' +
                '<div>' + logo + '<div style="font-size:16px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.8">' + cfg.direccion + ', ' + cfg.ciudad + ' · ' + cfg.telefono + '</div></div>' +
                '<div style="text-align:right"><div style="font-size:18px;font-weight:800">COT-00011</div><div style="font-size:10px;opacity:.8">' + _hoy() + '</div></div>' +
            '</div>' +
            '<div style="padding:16px 20px">' +
                '<div style="background:#eff6ff;border-radius:6px;padding:10px 14px;margin-bottom:16px">' +
                    '<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">' +
                        '<div><div style="font-size:9px;color:#64748b;margin-bottom:2px">EMISOR</div><div style="font-weight:600">Ana López</div></div>' +
                        '<div><div style="font-size:9px;color:#64748b;margin-bottom:2px">CLIENTE</div><div style="font-weight:700">Elena Flores Vásquez</div><div style="font-size:11px;color:#64748b">+591 72-333-444</div></div>' +
                    '</div></div>' +
                '<table style="width:100%;border-collapse:collapse;font-size:11px">' +
                '<thead><tr style="background:#2563eb;color:#fff"><th style="text-align:left;padding:6px 8px">Producto</th><th style="text-align:center;padding:6px 8px">Cant.</th><th style="text-align:right;padding:6px 8px">P.U.</th><th style="text-align:right;padding:6px 8px">Subtotal</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="display:flex;justify-content:flex-end;margin-top:12px">' +
                    '<div style="background:#ea580c;color:#fff;border-radius:6px;padding:10px 20px;text-align:right">' +
                        '<div style="font-size:10px;opacity:.8">TOTAL USD</div>' +
                        '<div style="font-size:18px;font-weight:800">$' + total.toFixed(2) + '</div>' +
                        '<div style="font-size:11px;opacity:.9">' + sym + ' ' + totalBs + '</div>' +
                    '</div></div>' +
                '<div style="margin-top:12px;font-size:10px;color:#64748b;text-align:center">Válido hasta: ' + _hoy() + '</div>' +
            '</div></div>'
        );

        // T2: Elegante Oscuro — slate + esmeralda
        if (id === 'T2') return (
            '<div style="font-family:sans-serif;font-size:12px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">' +
            '<div style="background:#1e293b;color:#fff;padding:16px 20px;display:flex;justify-content:space-between;align-items:center">' +
                '<div>' + logo + '<div style="font-size:16px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.7">' + cfg.direccion + ', ' + cfg.ciudad + '</div></div>' +
                '<div style="background:#10b981;color:#fff;border-radius:6px;padding:8px 14px;text-align:right">' +
                    '<div style="font-size:9px;opacity:.85">COTIZACIÓN</div>' +
                    '<div style="font-size:16px;font-weight:800">COT-00011</div>' +
                    '<div style="font-size:10px;opacity:.8">' + _hoy() + '</div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:16px 20px">' +
                '<div style="background:#f0fdf4;border-left:3px solid #10b981;padding:8px 12px;margin-bottom:14px;border-radius:0 6px 6px 0">' +
                    '<div style="font-size:9px;font-weight:700;color:#10b981">CLIENTE</div>' +
                    '<div style="font-weight:700">Elena Flores Vásquez</div>' +
                    '<div style="font-size:11px;color:#64748b">+591 72-333-444</div>' +
                '</div>' +
                '<table style="width:100%;border-collapse:collapse;font-size:11px">' +
                '<thead><tr style="background:#f1f5f9"><th style="text-align:left;padding:6px 8px;border-bottom:1px solid #e2e8f0">Producto</th><th style="text-align:center;padding:6px;border-bottom:1px solid #e2e8f0">Cant.</th><th style="text-align:right;padding:6px 8px;border-bottom:1px solid #e2e8f0">P.U.</th><th style="text-align:right;padding:6px 8px;border-bottom:1px solid #e2e8f0">Subtotal</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="display:flex;justify-content:flex-end;margin-top:12px">' +
                    '<div style="background:#1e293b;color:#6ee7b7;border-radius:6px;padding:10px 20px;text-align:right">' +
                        '<div style="font-size:10px;opacity:.8">TOTAL USD</div>' +
                        '<div style="font-size:18px;font-weight:800">$' + total.toFixed(2) + '</div>' +
                        '<div style="font-size:11px;opacity:.9">' + sym + ' ' + totalBs + '</div>' +
                    '</div></div>' +
            '</div></div>'
        );

        // T3: Minimalista
        if (id === 'T3') return (
            '<div style="font-family:sans-serif;font-size:12px;padding:20px;border:1px solid #e2e8f0;border-radius:8px">' +
            '<div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;padding-bottom:12px;border-bottom:1px solid #e2e8f0">' +
                '<div><div style="font-size:16px;font-weight:700">Cotización — ' + cfg.nombre + '</div></div>' +
                '<div style="text-align:right"><div style="font-size:14px;font-weight:700;color:#2563eb">COT-00011</div><div style="font-size:10px;color:#64748b">' + _hoy() + '</div></div>' +
            '</div>' +
            '<div style="font-size:11px;color:#64748b;margin-bottom:16px">Cliente: <b style="color:#0f172a">Elena Flores Vásquez</b></div>' +
            '<table style="width:100%;border-collapse:collapse;font-size:11px"><thead><tr style="border-bottom:2px solid #0f172a">' +
            '<th style="text-align:left;padding:5px 4px">Cant.</th><th style="text-align:left;padding:5px 4px">Descripción</th><th style="text-align:right;padding:5px 4px">Precio</th></tr></thead>' +
            '<tbody>' + items.map(function (i, idx) {
                return '<tr style="background:' + (idx % 2 === 0 ? '#f8fafc' : '#fff') + '"><td style="padding:4px">' + i.qty + '</td><td style="padding:4px">' + i.name + '</td><td style="text-align:right;padding:4px">$' + i.sub.toFixed(2) + '</td></tr>';
            }).join('') + '</tbody></table>' +
            '<div style="display:flex;justify-content:flex-end;margin-top:12px;padding-top:8px;border-top:2px solid #0f172a">' +
                '<div style="text-align:right"><div style="font-size:16px;font-weight:800">TOTAL: $' + total.toFixed(2) + '</div>' +
                '<div style="font-size:11px;color:#64748b">' + sym + ' ' + totalBs + '</div></div>' +
            '</div></div>'
        );

        // T4: Coral Profesional
        if (id === 'T4') return (
            '<div style="font-family:sans-serif;font-size:12px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">' +
            '<div style="border-left:6px solid #dc2626;padding:16px 20px;display:flex;justify-content:space-between;align-items:flex-start;gap:12px;border-bottom:1px solid #fee2e2">' +
                '<div>' + _logo(cfg, 'height:38px;object-fit:contain;display:block;margin-bottom:6px') +
                '<div style="font-size:16px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;color:#64748b">' + cfg.razonSocial + '</div>' +
                '<div style="font-size:10px;color:#64748b">' + cfg.direccion + ', ' + cfg.ciudad + '</div></div>' +
                '<div style="text-align:right">' +
                '<div style="font-size:10px;color:#64748b;text-transform:uppercase">Cotización</div>' +
                '<div style="font-size:18px;font-weight:800;color:#dc2626">COT-00011</div>' +
                '<div style="font-size:10px;color:#64748b">' + _hoy() + '</div></div>' +
            '</div>' +
            '<div style="padding:16px 20px">' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">' +
                    '<div style="background:#fef2f2;border-radius:6px;padding:8px 12px"><div style="font-size:9px;font-weight:700;color:#dc2626;margin-bottom:4px">EMISIÓN</div><div style="font-size:11.5px">Ana López</div></div>' +
                    '<div style="background:#f8fafc;border-radius:6px;padding:8px 12px"><div style="font-size:9px;font-weight:700;color:#64748b;margin-bottom:4px">CLIENTE</div><div style="font-size:12px;font-weight:700">Elena Flores Vásquez</div></div>' +
                '</div>' +
                '<table style="width:100%;border-collapse:collapse;font-size:11px;margin-bottom:12px">' +
                '<thead><tr style="background:#dc2626;color:#fff"><th style="text-align:left;padding:7px 10px">Producto</th><th style="text-align:center;padding:7px 8px">Cant.</th><th style="text-align:right;padding:7px 10px">P.U.</th><th style="text-align:right;padding:7px 10px">Subtotal</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="display:flex;justify-content:flex-end">' +
                    '<div style="background:#dc2626;color:#fff;border-radius:6px;padding:10px 14px;display:flex;justify-content:space-between;font-size:15px;font-weight:800;min-width:220px">' +
                    '<span>TOTAL USD</span><span>$' + total.toFixed(2) + '</span></div></div>' +
                '<div style="text-align:right;font-size:10px;color:#64748b;margin-top:4px">' + sym + ' ' + totalBs + '</div>' +
            '</div></div>'
        );

        // T5: Tech Pro
        if (id === 'T5') return (
            '<div style="font-family:sans-serif;font-size:12px;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">' +
            '<div style="background:#0c4a6e;color:#fff;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px">' +
                '<div>' + _logo(cfg, 'height:36px;object-fit:contain;background:#fff;padding:3px;border-radius:4px;display:block;margin-bottom:6px') +
                '<div style="font-size:16px;font-weight:800">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.75;margin-top:2px">' + cfg.direccion + ', ' + cfg.ciudad + '</div></div>' +
                '<div style="background:#06b6d4;border-radius:6px;padding:8px 14px;text-align:right">' +
                    '<div style="font-size:9px;opacity:.85;letter-spacing:.5px">COTIZACIÓN</div>' +
                    '<div style="font-size:16px;font-weight:800">COT-00011</div>' +
                    '<div style="font-size:10px;opacity:.8">' + _hoy() + '</div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:16px 20px">' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">' +
                    '<div style="background:#ecfeff;border-left:3px solid #06b6d4;padding:8px 12px;border-radius:0 6px 6px 0"><div style="font-size:9px;font-weight:700;color:#06b6d4;margin-bottom:4px">EMISIÓN</div><div style="font-size:11.5px">Ana López</div></div>' +
                    '<div style="background:#f0f9ff;border-left:3px solid #0c4a6e;padding:8px 12px;border-radius:0 6px 6px 0"><div style="font-size:9px;font-weight:700;color:#0c4a6e;margin-bottom:4px">CLIENTE</div><div style="font-size:12px;font-weight:700">Elena Flores Vásquez</div></div>' +
                '</div>' +
                '<table style="width:100%;border-collapse:collapse;font-size:11px;margin-bottom:12px">' +
                '<thead><tr style="background:#0c4a6e;color:#fff"><th style="text-align:left;padding:7px 10px">Producto</th><th style="text-align:center;padding:7px 8px">Cant.</th><th style="text-align:right;padding:7px 10px">P.U.</th><th style="text-align:right;padding:7px 10px">Subtotal</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="display:flex;justify-content:flex-end">' +
                    '<div style="background:#0c4a6e;color:#67e8f9;border-radius:6px;padding:10px 14px;display:flex;justify-content:space-between;font-size:15px;font-weight:800;min-width:220px">' +
                    '<span>TOTAL USD</span><span>$' + total.toFixed(2) + '</span></div></div>' +
                '<div style="text-align:right;font-size:10px;color:#64748b;margin-top:4px">' + sym + ' ' + totalBs + '</div>' +
            '</div></div>'
        );

        // T6: Premium Dorado
        return (
            '<div style="font-family:sans-serif;font-size:12px;border:1px solid #fde68a;border-radius:8px;overflow:hidden">' +
            '<div style="background:linear-gradient(135deg,#92400e,#b45309);color:#fef3c7;padding:18px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px">' +
                '<div>' + _logo(cfg, 'height:38px;object-fit:contain;background:rgba(255,255,255,.15);padding:3px;border-radius:4px;display:block;margin-bottom:6px') +
                '<div style="font-size:16px;font-weight:800;letter-spacing:.5px">' + cfg.nombre.toUpperCase() + '</div>' +
                '<div style="font-size:10px;opacity:.8;margin-top:2px">' + cfg.direccion + ', ' + cfg.ciudad + '</div></div>' +
                '<div style="background:#fbbf24;color:#78350f;border-radius:6px;padding:8px 14px;text-align:right">' +
                    '<div style="font-size:9px;font-weight:700;letter-spacing:.5px">COTIZACIÓN</div>' +
                    '<div style="font-size:16px;font-weight:900">COT-00011</div>' +
                    '<div style="font-size:10px">' + _hoy() + '</div>' +
                '</div>' +
            '</div>' +
            '<div style="padding:16px 20px">' +
                '<div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px">' +
                    '<div style="background:#fffbeb;border-left:3px solid #d97706;padding:8px 12px;border-radius:0 6px 6px 0"><div style="font-size:9px;font-weight:700;color:#d97706;margin-bottom:4px">EMISIÓN</div><div style="font-size:11.5px">Ana López</div></div>' +
                    '<div style="background:#fef9c3;border-left:3px solid #92400e;padding:8px 12px;border-radius:0 6px 6px 0"><div style="font-size:9px;font-weight:700;color:#92400e;margin-bottom:4px">CLIENTE</div><div style="font-size:12px;font-weight:700">Elena Flores Vásquez</div></div>' +
                '</div>' +
                '<table style="width:100%;border-collapse:collapse;font-size:11px;margin-bottom:12px">' +
                '<thead><tr style="background:#92400e;color:#fef3c7"><th style="text-align:left;padding:7px 10px">Producto</th><th style="text-align:center;padding:7px 8px">Cant.</th><th style="text-align:right;padding:7px 10px">P.U.</th><th style="text-align:right;padding:7px 10px">Subtotal</th></tr></thead>' +
                '<tbody>' + tbody + '</tbody></table>' +
                '<div style="display:flex;justify-content:flex-end">' +
                    '<div style="background:linear-gradient(90deg,#92400e,#b45309);color:#fef3c7;border-radius:6px;padding:10px 14px;display:flex;justify-content:space-between;font-size:15px;font-weight:800;min-width:220px">' +
                    '<span>TOTAL USD</span><span>$' + total.toFixed(2) + '</span></div></div>' +
                '<div style="text-align:right;font-size:10px;color:#78350f;margin-top:4px">' + sym + ' ' + totalBs + '</div>' +
            '</div></div>'
        );
    };

})();
