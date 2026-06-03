<?php
require_once ROOT . '/model/services/ConfigService.php';
require_once ROOT . '/model/services/MetodoPagoService.php';

if (!Session::puede('config', 'leer')) {
    header('Location: ' . url('dashboard'));
    exit;
}

$op = $_GET['op'] ?? 'ver';

switch ($op) {

    case 'ver':
        $config  = Session::getConfig();
        $metodos = MetodoPagoService::listar();
        $paginaTitulo = 'Configuración';
        $paginaIcono  = 'fa-gear';
        require ROOT . '/view/layout/header.php';
        require ROOT . '/view/config/frmConfig.php';
        require ROOT . '/view/layout/footer.php';
        break;

    case 'guardar-negocio':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $nombre = trim($_POST['Nombre'] ?? '');
        if ($nombre === '') jsonFail('El nombre del negocio es requerido');
        ConfigService::actualizarNegocio([
            'Nombre'           => $nombre,
            'RazonSocial'      => trim($_POST['RazonSocial']      ?? '') ?: null,
            'Ruc'              => trim($_POST['Ruc']              ?? '') ?: null,
            'Direccion'        => trim($_POST['Direccion']        ?? '') ?: null,
            'Ciudad'           => trim($_POST['Ciudad']           ?? '') ?: null,
            'Pais'             => trim($_POST['Pais']             ?? '') ?: null,
            'Telefono'         => trim($_POST['Telefono']         ?? '') ?: null,
            'Celular'          => trim($_POST['Celular']          ?? '') ?: null,
            'Email'            => trim($_POST['Email']            ?? '') ?: null,
            'SitioWeb'         => trim($_POST['SitioWeb']         ?? '') ?: null,
            'RegimenTributario'=> trim($_POST['RegimenTributario']?? '') ?: null,
        ]);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Información del negocio actualizada');

    case 'guardar-logo':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();

        if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
            jsonFail('No se recibió ningún archivo de imagen');
        }

        $file     = $_FILES['logo'];
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mime     = $finfo->file($file['tmp_name']);
        $allowed  = ['image/png', 'image/jpeg', 'image/webp', 'image/gif'];

        if (!in_array($mime, $allowed, true)) {
            jsonFail('Formato no permitido — usa PNG, JPG, WebP o GIF');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            jsonFail('El archivo supera el límite de 2 MB');
        }

        // Eliminar logo anterior si existe
        $old = Session::getConfig()['LogoImagen'] ?? null;
        if ($old) {
            $oldAbs = ROOT . '/view/' . $old;
            if (file_exists($oldAbs)) {
                unlink($oldAbs);
            }
        }

        $destDir = ROOT . '/view/images/logos/';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $ext      = match($mime) {
            'image/jpeg' => 'jpg',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            default      => 'png',
        };
        $filename = 'logo_' . time() . '.' . $ext;
        $destAbs  = $destDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destAbs)) {
            jsonFail('Error al guardar el archivo en el servidor');
        }

        $relPath = 'images/logos/' . $filename;
        ConfigService::actualizarLogo($relPath);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Logo actualizado', ['logoUrl' => BASE_URL . 'view/' . $relPath]);

    case 'quitar-logo':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();

        $old = Session::getConfig()['LogoImagen'] ?? null;
        if ($old) {
            $oldAbs = ROOT . '/view/' . $old;
            if (file_exists($oldAbs)) {
                unlink($oldAbs);
            }
        }

        ConfigService::actualizarLogo(null);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Logo eliminado');

    case 'guardar-divisa':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $tc = (float) ($_POST['TipoCambio']          ?? 0);
        $mv =    trim($_POST['MonedaVisualizacion']   ?? '');
        $sm =    trim($_POST['SimboloMoneda']         ?? '');
        if ($tc <= 0 || $mv === '' || $sm === '') jsonFail('Datos de moneda inválidos');
        ConfigService::actualizarDivisa($tc, $mv, $sm, Session::getId());
        Session::setConfig(ConfigService::obtener());
        jsonOk('Tipo de cambio actualizado');

    case 'guardar-facturacion':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $iva  = (float) ($_POST['Iva']              ?? 0);
        $pref =    trim($_POST['PrefijoFactura']     ?? '');
        $seq  =    (int)($_POST['SecuencialFactura'] ?? 0);
        if ($pref === '' || $seq < 1) jsonFail('Datos de facturación inválidos');
        ConfigService::actualizarFacturacion($iva, $pref, $seq);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Configuración de facturación actualizada');

    case 'guardar-mensajes':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        ConfigService::actualizarMensajes(
            trim($_POST['MensajeRecibo']      ?? ''),
            trim($_POST['PieFactura']         ?? ''),
            trim($_POST['MensajeWhatsapp']    ?? ''),
            trim($_POST['CodigoPaisWhatsapp'] ?? '591')
        );
        Session::setConfig(ConfigService::obtener());
        jsonOk('Mensajes actualizados');

    case 'guardar-mensajes-recibo':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        ConfigService::actualizarMensajesRecibo(
            trim($_POST['MensajeRecibo'] ?? ''),
            trim($_POST['PieFactura']    ?? '')
        );
        Session::setConfig(ConfigService::obtener());
        jsonOk('Mensajes de recibo actualizados');

    case 'guardar-whatsapp':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        ConfigService::actualizarWhatsapp(
            trim($_POST['MensajeWhatsapp']    ?? ''),
            trim($_POST['CodigoPaisWhatsapp'] ?? '591')
        );
        Session::setConfig(ConfigService::obtener());
        jsonOk('Configuración de WhatsApp guardada');

    case 'guardar-plantilla-recibo':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $p = $_POST['plantilla'] ?? '';
        if (!in_array($p, ['T1','T2','T3','T4','T5','T6'], true)) jsonFail('Plantilla inválida');
        ConfigService::actualizarPlantillaRecibo($p);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Plantilla de recibo actualizada');

    case 'guardar-plantilla-cotizacion':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $p = $_POST['plantilla'] ?? '';
        if (!in_array($p, ['T1','T2','T3','T4','T5','T6'], true)) jsonFail('Plantilla inválida');
        ConfigService::actualizarPlantillaCotizacion($p);
        Session::setConfig(ConfigService::obtener());
        jsonOk('Plantilla de cotización actualizada');

    case 'toggle-metodo-pago':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $id     = (int) ($_POST['id']     ?? 0);
        $activo = ($_POST['activo'] ?? '0') === '1';
        if ($id < 1) jsonFail('Método de pago inválido');
        MetodoPagoService::toggleActivo($id, $activo);
        jsonOk();

    case 'guardar-metodo-pago':
        if (!Session::puede('config', 'editar')) jsonFail('Sin permiso', 403);
        verificarCsrfPost();
        $id = (int) ($_POST['Id'] ?? 0);
        if ($id < 1) jsonFail('ID de método de pago inválido');
        $accion = $_POST['qr_accion'] ?? 'mantener';
        MetodoPagoService::actualizarDetalles($id, [
            'Nombre'       => trim($_POST['Nombre']       ?? ''),
            'Banco'        => trim($_POST['Banco']        ?? '') ?: null,
            'NombreCuenta' => trim($_POST['NombreCuenta'] ?? '') ?: null,
            'NumeroCuenta' => trim($_POST['NumeroCuenta'] ?? '') ?: null,
            'Titular'      => trim($_POST['Titular']      ?? '') ?: null,
            'ImagenQR'     => trim($_POST['qr_nueva']     ?? '') ?: null,
        ], $accion);
        jsonOk('Método de pago actualizado');

    case 'cambiar-email':
        if (!Session::isLoggedIn()) jsonFail('Sin sesión', 401);
        verificarCsrfPost();
        $passActual  = $_POST['password_actual'] ?? '';
        $nuevoEmail  = trim($_POST['nuevo_email'] ?? '');
        if ($passActual === '' || $nuevoEmail === '') jsonFail('Completa todos los campos');
        if (!filter_var($nuevoEmail, FILTER_VALIDATE_EMAIL))  jsonFail('Correo inválido');
        $row = DB::callOne('sp_trabajador_ObtenerHash', [Session::getId()]);
        if (!$row || !password_verify($passActual, $row['Password'])) jsonFail('Contraseña actual incorrecta');
        DB::call('sp_trabajador_ActualizarEmail', [Session::getId(), $nuevoEmail]);
        jsonOk('Correo actualizado correctamente');

    case 'cambiar-password':
        if (!Session::isLoggedIn()) jsonFail('Sin sesión', 401);
        verificarCsrfPost();
        $passActual  = $_POST['password_actual']   ?? '';
        $nuevaPass   = $_POST['nueva_password']    ?? '';
        if ($passActual === '' || $nuevaPass === '') jsonFail('Completa todos los campos');
        if (strlen($nuevaPass) < 6) jsonFail('La contraseña debe tener al menos 6 caracteres');
        $row = DB::callOne('sp_trabajador_ObtenerHash', [Session::getId()]);
        if (!$row || !password_verify($passActual, $row['Password'])) jsonFail('Contraseña actual incorrecta');
        DB::call('sp_trabajador_ActualizarPassword', [Session::getId(), password_hash($nuevaPass, PASSWORD_DEFAULT)]);
        jsonOk('Contraseña actualizada correctamente');

    default:
        header('Location: ' . url('config'));
        exit;
}
