<?php
require_once ROOT . '/model/services/RolService.php';

if (!Session::puede('roles', 'leer')) {
    header('Location: ' . url('dashboard'));
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $roles   = RolService::listar();
        $modulos = RolService::listarModulos();
        $workers = RolService::listarTrabajadoresActivos();

        $rolesConPermisos = [];
        foreach ($roles as $rol) {
            $rol['permisos'] = RolService::obtenerPermisos((int)$rol['Id']);
            $rolesConPermisos[] = $rol;
        }

        $paginaTitulo = 'Roles y Permisos';
        $paginaIcono  = 'fa-shield-halved';
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/roles/frmRoles.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar':
        $id     = (int)($_POST['id'] ?? 0);
        $esNuevo = ($id === 0);

        if ($esNuevo && !Session::puede('roles', 'crear'))   jsonFail('Sin permiso', 403);
        if (!$esNuevo && !Session::puede('roles', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();

        $nombre      = trim($_POST['nombre']      ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '') ?: null;
        $color       = trim($_POST['color']       ?? '#3b82f6');

        if ($nombre === '') jsonFail('El nombre del rol es requerido');

        $modulos     = RolService::listarModulos();
        $permisosMap = [];
        foreach ($modulos as $mod) {
            $c = $mod['Clave'];
            $permisosMap[$c] = [
                'leer'     => isset($_POST["perm_{$c}_leer"])     ? 1 : 0,
                'crear'    => isset($_POST["perm_{$c}_crear"])    ? 1 : 0,
                'editar'   => isset($_POST["perm_{$c}_editar"])   ? 1 : 0,
                'eliminar' => isset($_POST["perm_{$c}_eliminar"]) ? 1 : 0,
            ];
        }

        if ($esNuevo) {
            $id = RolService::crear($nombre, $descripcion, $color);
            if ($id === 0) jsonFail('Error al crear el rol');
        } else {
            if (!RolService::obtenerPorId($id)) jsonFail('Rol no encontrado');
            RolService::actualizar($id, $nombre, $descripcion, $color);
        }

        RolService::guardarPermisos($id, $permisosMap, $modulos);

        // Actualizar permisos en sesión si el usuario editó su propio rol
        if (Session::getIdRol() === $id) {
            $_SESSION['permisos'] = RolService::obtenerPermisos($id);
        }

        jsonOk($esNuevo ? 'Rol creado correctamente' : 'Rol actualizado');

    case 'eliminar':
        if (!Session::puede('roles', 'eliminar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();

        $id = (int)($_POST['id'] ?? 0);
        if ($id < 1) jsonFail('ID inválido');

        $rol = RolService::obtenerPorId($id);
        if (!$rol) jsonFail('Rol no encontrado');
        if ((bool)$rol['EsSistema']) jsonFail('Los roles del sistema no se pueden eliminar');

        $workers = RolService::listarTrabajadoresActivos();
        $asignados = array_filter($workers, fn($w) => (int)$w['IdRol'] === $id);
        if (count($asignados) > 0) {
            $n = count($asignados);
            jsonFail("Este rol tiene {$n} trabajador" . ($n > 1 ? 'es' : '') . " asignado" . ($n > 1 ? 's' : '') . ". Reasigna antes de eliminar.");
        }

        RolService::eliminar($id);
        jsonOk('Rol eliminado');

    default:
        header('Location: ' . url('roles'));
        exit;
}
