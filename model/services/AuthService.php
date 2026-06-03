<?php
require_once ROOT . '/model/DB.php';
require_once ROOT . '/model/Session.php';

class AuthService {

    public static function autenticar(string $email, string $password): bool {
        if ($email === '' || $password === '') return false;

        $usuario = self::verificarCredenciales($email, $password);
        if ($usuario === null) return false;

        Session::login(self::construirDatosSesion($usuario));
        self::cargarConfigEnSesion();
        return true;
    }

    public static function cerrarSesion(): void {
        Session::logout();
    }

    // ── Métodos internos ─────────────────────────────────────────────────

    private static function verificarCredenciales(string $email, string $password): ?array {
        $usuario = DB::callOne('sp_auth_ObtenerDatosDeAcceso', [$email]);

        if ($usuario === null)                                      return null;
        if ($usuario['Estado'] !== 'activo')                       return null;
        if (!password_verify($password, $usuario['Password']))     return null;

        return $usuario;
    }

    private static function construirDatosSesion(array $usuario): array {
        return [
            'id'       => $usuario['Id'],
            'nombre'   => $usuario['Nombre'],
            'avatar'   => $usuario['Avatar']      ?? '??',
            'color'    => $usuario['ColorAvatar'] ?? '#3b82f6',
            'idRol'    => $usuario['IdRol'],
            'rol'      => $usuario['NombreRol'],
            'permisos' => self::cargarPermisosPorRol((int)$usuario['IdRol']),
        ];
    }

    private static function cargarConfigEnSesion(): void {
        require_once ROOT . '/model/services/ConfigService.php';
        try {
            Session::setConfig(ConfigService::obtener());
        } catch (\Throwable) {}
    }

    private static function cargarPermisosPorRol(int $idRol): array {
        $rows     = DB::call('sp_auth_ObtenerPermisosPorRol', [$idRol]);
        $permisos = [];

        foreach ($rows as $row) {
            $permisos[$row['Clave']] = [
                'leer'     => (bool)$row['Leer'],
                'crear'    => (bool)$row['Crear'],
                'editar'   => (bool)$row['Editar'],
                'eliminar' => (bool)$row['Eliminar'],
            ];
        }

        return $permisos;
    }
}
