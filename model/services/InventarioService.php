<?php
require_once ROOT . '/model/DB.php';

class InventarioService {
    public static function listarMovimientos($idProducto = null, $tipo = null, $page = 1, $limit = 15) {
        $idProducto = !empty($idProducto) ? (int)$idProducto : 0;
        $tipo = $tipo ?? 'all';
        $offset = ($page - 1) * $limit;
        
        $movimientos = DB::call('sp_inventario_ListarMovimientos', [$idProducto, $tipo, (int)$limit, (int)$offset]);
        
        $contar = DB::callOne('sp_inventario_ContarMovimientos', [$idProducto, $tipo]);
        $totalItems = $contar['Total'] ?? 0;
        $totalPages = ceil($totalItems / $limit);

        return [
            'items' => $movimientos,
            'total' => $totalItems,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    public static function listarBajoStock() {
        return DB::call('sp_inventario_ProductosBajoStock');
    }

    public static function obtenerResumen() {
        return DB::callOne('sp_inventario_Resumen');
    }

    public static function registrarAjuste($idProducto, $cantidad, $tipo, $motivo, $idTrabajador, $idProveedor = null) {
        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor a 0");
        }

        if (!in_array($tipo, ['entrada', 'salida', 'ajuste'])) {
            throw new Exception("Tipo de ajuste inválido");
        }

        try {
            DB::call('sp_inventario_RegistrarAjuste', [
                (int)$idProducto,
                (int)$cantidad,
                $tipo,
                $motivo,
                (int)$idTrabajador,
                $idProveedor ? (int)$idProveedor : null
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == '45000') {
                throw new Exception($e->getMessage());
            }
            throw $e;
        }
    }
}
