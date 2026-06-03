<?php
require_once ROOT . '/model/DB.php';

class RolService {

    public static function listar(): array {
        return DB::call('sp_roles_Listar');
    }

    public static function listarModulos(): array {
        return DB::call('sp_roles_ListarModulos');
    }

    public static function listarTrabajadoresActivos(): array {
        return DB::call('sp_roles_ListarTrabajadoresActivos');
    }

    public static function obtenerPorId(int $id): ?array {
        return DB::callOne('sp_roles_ObtenerPorId', [$id]);
    }

    public static function obtenerPermisos(int $idRol): array {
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

    public static function crear(string $nombre, ?string $descripcion, string $color): int {
        $row = DB::callOne('sp_roles_Crear', [$nombre, $descripcion, $color]);
        return (int)($row['NuevoId'] ?? 0);
    }

    public static function actualizar(int $id, string $nombre, ?string $descripcion, string $color): void {
        DB::call('sp_roles_Actualizar', [$id, $nombre, $descripcion, $color]);
    }

    public static function guardarPermisos(int $idRol, array $permisosMap, array $modulos): void {
        foreach ($modulos as $mod) {
            $clave    = $mod['Clave'];
            $idModulo = (int)$mod['Id'];
            $p        = $permisosMap[$clave] ?? ['leer' => 0, 'crear' => 0, 'editar' => 0, 'eliminar' => 0];
            DB::call('sp_roles_GuardarPermiso', [
                $idRol,
                $idModulo,
                (int)$p['leer'],
                (int)$p['crear'],
                (int)$p['editar'],
                (int)$p['eliminar'],
            ]);
        }
    }

    public static function eliminar(int $id): void {
        DB::call('sp_roles_Eliminar', [$id]);
    }
}
