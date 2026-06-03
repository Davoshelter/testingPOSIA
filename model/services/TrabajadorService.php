<?php
require_once ROOT . '/model/DB.php';

class TrabajadorService {
    public static function listar() {
        return DB::call('sp_trabajador_Listar');
    }

    public static function obtenerPorId($id) {
        return DB::callOne('sp_trabajador_ObtenerPorId', [(int)$id]);
    }

    public static function guardar($datos) {
        $id = isset($datos['id']) ? (int)$datos['id'] : 0;
        $nombre = $datos['nombre'] ?? '';
        $idRol = isset($datos['idRol']) ? (int)$datos['idRol'] : 0;
        $email = $datos['email'] ?? '';
        $password = $datos['password'] ?? '';
        $telefono = $datos['telefono'] ?? '';
        $direccion = $datos['direccion'] ?? '';
        $estado = $datos['estado'] ?? 'activo';
        $salario = isset($datos['salario']) ? (float)$datos['salario'] : 0;
        $avatar = $datos['avatar'] ?? '';
        $colorAvatar = $datos['colorAvatar'] ?? '#000000';

        if (empty($nombre)) throw new Exception("El nombre es obligatorio");
        if ($idRol <= 0) throw new Exception("El rol es obligatorio");

        // Regla de Encriptación
        if (!empty($password)) {
            $password = password_hash($password, PASSWORD_DEFAULT);
        }

        $result = DB::callOne('sp_trabajador_Guardar', [
            $id,
            $nombre,
            $idRol,
            $email,
            $password,
            $telefono,
            $direccion,
            $estado,
            $salario,
            $avatar,
            $colorAvatar
        ]);

        return $result;
    }

    public static function eliminar($id) {
        $id = (int)$id;
        if ($id === 1) {
            throw new Exception("No se puede eliminar la cuenta del Administrador principal del sistema");
        }

        $trabajador = self::obtenerPorId($id);
        if ($trabajador && $trabajador['IdRol'] == 1) {
            throw new Exception("No se puede eliminar la cuenta de un Administrador principal del sistema");
        }

        DB::call('sp_trabajador_Eliminar', [$id]);
        return true;
    }
}
