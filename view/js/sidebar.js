document.getElementById('btnToggleSidebar')?.addEventListener('click', function () {
    const isMobile = window.innerWidth <= 768;
    const sidebar = document.getElementById('sidebar');
    const wrapper = document.getElementById('mainWrapper');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (isMobile) {
        sidebar.classList.toggle('mobile-open');
        if (overlay) overlay.classList.toggle('active');
    } else {
        sidebar.classList.toggle('collapsed');
        wrapper.classList.toggle('sidebar-collapsed');
    }
});

document.getElementById('sidebarOverlay')?.addEventListener('click', function () {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) sidebar.classList.remove('mobile-open');
    this.classList.remove('active');
});
