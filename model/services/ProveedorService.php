<?php
require_once ROOT . '/model/DB.php';

class ProveedorService {
    public static function listar($buscar = '', $page = 1, $limit = 12, $sortDesc = false) {
        $offset = ($page - 1) * $limit;
        
        $proveedores = DB::call('sp_proveedor_Listar', [
            $buscar,
            (int)$limit,
            (int)$offset,
            (int)$sortDesc
        ]);

        $contar = DB::callOne('sp_proveedor_Contar', [
            $buscar
        ]);

        $totalItems = $contar['Total'] ?? 0;
        $totalPages = ceil($totalItems / $limit);

        return [
            'items' => $proveedores,
            'total' => $totalItems,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    public static function obtenerPorId($id) {
        return DB::callOne('sp_proveedor_ObtenerPorId', [(int)$id]);
    }

    public static function obtenerResumen() {
        return DB::callOne('sp_proveedor_Resumen');
    }

    public static function obtenerDetalleProductos($id) {
        return DB::call('sp_proveedor_DetalleProductos', [(int)$id]);
    }

    public static function obtenerDetalleMovimientos($id) {
        return DB::call('sp_proveedor_DetalleMovimientos', [(int)$id]);
    }

    public static function guardar($datos) {
        $id = isset($datos['id']) ? (int)$datos['id'] : 0;
        $nombre = $datos['nombre'] ?? '';
        $contacto = $datos['contacto'] ?? '';
        $ruc = $datos['ruc'] ?? '';
        $email = $datos['email'] ?? '';
        $telefono = $datos['telefono'] ?? '';
        $direccion = $datos['direccion'] ?? '';
        $condicionPago = $datos['condicionPago'] ?? 'Contado';
        $estado = $datos['estado'] ?? 'activo';
        
        $categorias = isset($datos['categorias']) && is_array($datos['categorias']) ? $datos['categorias'] : [];

        if (empty($nombre)) {
            throw new Exception("El nombre del proveedor es obligatorio");
        }

        $result = DB::callOne('sp_proveedor_Guardar', [
            $id,
            $nombre,
            $contacto,
            $ruc,
            $email,
            $telefono,
            $direccion,
            $condicionPago,
            $estado
        ]);

        $nuevoId = $result['NuevoId'] ?? $id;

        // DB::execute no usa JSON en MySQL
        DB::execute('DELETE FROM ProveedorCategoria WHERE IdProveedor = ?', [(int)$nuevoId]);
        foreach ($categorias as $catId) {
            DB::execute('INSERT INTO ProveedorCategoria (IdProveedor, IdCategoria) VALUES (?, ?)', [(int)$nuevoId, (int)$catId]);
        }

        return ['NuevoId' => $nuevoId];
    }

    public static function eliminar($id) {
        try {
            DB::call('sp_proveedor_Eliminar', [(int)$id]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == '45000') {
                throw new Exception($e->getMessage());
            }
            throw $e;
        }
    }
}
