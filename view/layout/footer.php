  </main><!-- /content-area -->
</div><!-- /main-wrapper -->

<!-- Overlay mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Toast container -->
<div class="toast-container" id="toastContainer"></div>

<!-- Modal genérico reutilizable -->
<div class="modal-overlay" id="modalGeneral"
     onclick="if(event.target===this)cerrarModal()">
  <div class="modal-box" id="modalGeneralBox">
    <div class="modal-header">
      <h3 id="modalGeneralTitulo"></h3>
      <button class="modal-close-btn" onclick="cerrarModal()">
        <i class="fas fa-times"></i>
      </button>
    </div>
    <div class="modal-body" id="modalGeneralCuerpo"></div>
  </div>
</div>

<?php require ROOT . '/view/components/confirmLogout.php'; ?>

<script src="<?= BASE_URL ?>view/js/app.js"></script>
<script src="<?= BASE_URL ?>view/js/logout.js"></script>
<script src="<?= BASE_URL ?>view/js/sidebar.js"></script>
<script src="<?= BASE_URL ?>view/js/topbar.js"></script>

<?php if (($mod ?? '') === 'config'): ?>
<script src="<?= BASE_URL ?>view/js/config-plantillas.js"></script>
<script src="<?= BASE_URL ?>view/js/config.js"></script>
<?php endif; ?>

<?php if (($mod ?? '') === 'roles'): ?>
<script src="<?= BASE_URL ?>view/js/roles.js"></script>
<?php endif; ?>

</body>
</html>
