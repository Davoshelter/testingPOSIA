function confirmarLogout() {
    var overlay = document.getElementById('confirmLogoutOverlay');
    if (!overlay) return true; // sin overlay: el href del <a> navega directo
    overlay.classList.add('open');
    return false;
}

function cerrarConfirmLogout() {
    var overlay = document.getElementById('confirmLogoutOverlay');
    if (overlay) overlay.classList.remove('open');
}

function confirmarLogoutOk() {
    var overlay = document.getElementById('confirmLogoutOverlay');
    if (overlay) window.location.href = overlay.dataset.url;
}
