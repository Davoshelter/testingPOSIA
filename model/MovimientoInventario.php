<?php

class MovimientoInventario {
    const TIPO_ENTRADA = 'entrada';
    const TIPO_SALIDA  = 'salida';
    const TIPO_AJUSTE  = 'ajuste';

    public function __construct(
        public int     $Id           = 0,
        public string  $Fecha        = '',
        public string  $Tipo         = self::TIPO_ENTRADA,
        public int     $IdProducto   = 0,
        public int     $Cantidad     = 0,
        public string  $Motivo       = '',
        public ?int    $IdProveedor  = null,
        public int     $IdTrabajador = 0,
        public ?string $CreadoEn     = null,
    ) {}
}
