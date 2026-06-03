<?php

class Venta {
    const ESTADO_COMPLETADA = 'completada';
    const ESTADO_CANCELADA  = 'cancelada';

    public function __construct(
        public int     $Id               = 0,
        public string  $Fecha            = '',
        public int     $IdCliente        = 0,
        public int     $IdTrabajador     = 0,
        public int     $IdMetodoPago     = 0,
        public float   $Subtotal         = 0.00,
        public float   $Descuento        = 0.00,
        public float   $MontoDescuento   = 0.00,
        public float   $Impuesto         = 0.00,
        public float   $Total            = 0.00,
        public ?float  $EfectivoRecibido = null,
        public ?string $DireccionEnvio   = null,
        public string  $Estado           = self::ESTADO_COMPLETADA,
        public ?string $HashQR           = null,
        public ?string $CreadoEn         = null,
    ) {}
}
