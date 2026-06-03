(function () {
    function actualizarReloj() {
        var ahora  = new Date();
        var fecha  = ahora.toLocaleDateString('es-BO', { day: '2-digit', month: 'short', year: 'numeric' });
        var hora   = ahora.toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        var elFecha = document.getElementById('topbarDate');
        var elHora  = document.getElementById('topbarTime');
        if (elFecha) elFecha.textContent = fecha;
        if (elHora)  elHora.textContent  = hora;
    }
    actualizarReloj();
    setInterval(actualizarReloj, 1000);
})();
