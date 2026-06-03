<?php

class Producto {
    const UNIDAD_UND = 'und';
    const UNIDAD_KG  = 'kg';
    const UNIDAD_LT  = 'lt';
    const UNIDAD_GR  = 'gr';

    const ESTADO_ACTIVO   = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

    public function __construct(
        public int     $Id               = 0,
        public string  $Codigo           = '',
        public string  $Nombre           = '',
        public int     $IdCategoria      = 0,
        public float   $PrecioCompra     = 0.0,
        public float   $PrecioVenta      = 0.0,
        public int     $Stock            = 0,
        public int     $StockMinimo      = 0,
        public string  $Unidad           = self::UNIDAD_UND,
        public string  $Estado           = self::ESTADO_ACTIVO,
        public ?int    $IdProveedor      = null,
        public int     $UnidadesVendidas = 0,
        public ?string $Imagen           = null,
        public ?string $CreadoEn         = null,
        public ?string $ActualizadoEn    = null,
    ) {}
}
