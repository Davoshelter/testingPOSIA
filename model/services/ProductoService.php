<?php
require_once ROOT . '/model/DB.php';

class ProductoService {
    public static function listar($buscar = '', $idCategoria = 0, $estado = 'all', $page = 1, $limit = 12, $sortDesc = false) {
        $offset = ($page - 1) * $limit;
        
        $productos = DB::call('sp_producto_Listar', [
            $buscar, 
            (int)$idCategoria, 
            $estado, 
            (int)$limit, 
            (int)$offset, 
            (int)$sortDesc
        ]);

        $contar = DB::callOne('sp_producto_Contar', [
            $buscar, 
            (int)$idCategoria, 
            $estado
        ]);

        $totalItems = $contar['Total'] ?? 0;
        $totalPages = ceil($totalItems / $limit);

        return [
            'items' => $productos,
            'total' => $totalItems,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    public static function listarSimples() {
        return DB::call('sp_producto_ListarSimples');
    }

    public static function obtenerPorId($id) {
        return DB::callOne('sp_producto_ObtenerPorId', [(int)$id]);
    }

    public static function guardar($datos, $archivoImagen = null) {
        $id = isset($datos['id']) ? (int)$datos['id'] : 0;
        $codigo = $datos['codigo'] ?? '';
        $nombre = $datos['nombre'] ?? '';
        $idCategoria = isset($datos['idCategoria']) ? (int)$datos['idCategoria'] : 0;
        $precioCompra = isset($datos['precioCompra']) ? (float)$datos['precioCompra'] : 0;
        $precioVenta = isset($datos['precioVenta']) ? (float)$datos['precioVenta'] : 0;
        $stock = isset($datos['stock']) ? (int)$datos['stock'] : 0;
        $stockMinimo = isset($datos['stockMinimo']) ? (int)$datos['stockMinimo'] : 0;
        $unidad = $datos['unidad'] ?? 'und';
        $estado = $datos['estado'] ?? 'activo';
        $idProveedor = !empty($datos['idProveedor']) ? (int)$datos['idProveedor'] : null;
        
        $imagenPath = null;
        if (isset($datos['eliminarImagen']) && $datos['eliminarImagen'] == '1') {
            $imagenPath = '';
        }
        if (!empty($datos['imagenBase64'])) {
            $imagenPath = self::guardarImagenBase64($datos['imagenBase64']);
        }

        if (empty($codigo)) throw new Exception("El código es obligatorio");
        if (empty($nombre)) throw new Exception("El nombre es obligatorio");
        if ($idCategoria <= 0) throw new Exception("La categoría es obligatoria");

        // Validar código único
        $verificacion = DB::callOne('sp_producto_VerificarCodigoUnico', [$id, $codigo]);
        if ($verificacion['Existe'] > 0) {
            throw new Exception("El código de producto ya se encuentra registrado");
        }

        $result = DB::callOne('sp_producto_Guardar', [
            $id,
            $codigo,
            $nombre,
            $idCategoria,
            $precioCompra,
            $precioVenta,
            $stock,
            $stockMinimo,
            $unidad,
            $estado,
            $idProveedor,
            $imagenPath
        ]);

        return $result;
    }

    private static function guardarImagenBase64($base64Data) {
        $uploadDir = ROOT . '/public/img/products/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Extraer formato y datos
        // data:image/webp;base64,UklGR...
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
            $data = substr($base64Data, strpos($base64Data, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, webp

            if (!in_array($type, ['jpg', 'jpeg', 'png', 'webp'])) {
                throw new Exception('Formato de imagen inválido.');
            }

            $data = base64_decode($data);
            if ($data === false) {
                throw new Exception('Fallo al decodificar la imagen en base64.');
            }
        } else {
            throw new Exception('Información de imagen base64 inválida.');
        }

        $filename = uniqid('prod_') . '.' . $type;
        $destination = $uploadDir . $filename;
        
        if (file_put_contents($destination, $data) === false) {
            throw new Exception('No se pudo guardar la imagen.');
        }

        return 'public/img/products/' . $filename;
    }

    public static function eliminar($id) {
        DB::call('sp_producto_Eliminar', [(int)$id]);
        return true;
    }
}
