/* ============================================================
   APP.JS — Utilidades globales compartidas por todos los módulos
   ============================================================ */

// ── Toasts ────────────────────────────────────────────────────────────────

const _toastIconos = {
    success: 'fa-check-circle',
    error:   'fa-circle-xmark',
    warning: 'fa-triangle-exclamation',
    info:    'fa-circle-info',
};

function showToast(msg, tipo) {
    tipo = tipo || 'success';
    var container = document.getElementById('toastContainer');
    if (!container) return;
    var el = document.createElement('div');
    el.className = 'toast ' + tipo;
    el.innerHTML =
        '<i class="fas ' + (_toastIconos[tipo] || _toastIconos.info) + '"></i>' +
        '<span>' + msg + '</span>' +
        '<button class="toast-close" onclick="this.parentElement.remove()">' +
        '<i class="fas fa-times"></i></button>';
    container.appendChild(el);
    setTimeout(function () { if (el.parentElement) el.remove(); }, 4000);
}

// ── Modal genérico ────────────────────────────────────────────────────────

function abrirModal(titulo, html, tamanio) {
    document.getElementById('modalGeneralTitulo').textContent = titulo;
    document.getElementById('modalGeneralCuerpo').innerHTML = html;
    var box = document.getElementById('modalGeneralBox');
    box.className = 'modal-box' + (tamanio ? ' ' + tamanio : '');
    document.getElementById('modalGeneral').classList.add('open');
}

function cerrarModal() {
    document.getElementById('modalGeneral').classList.remove('open');
    setTimeout(function () {
        document.getElementById('modalGeneralCuerpo').innerHTML = '';
    }, 200);
}
