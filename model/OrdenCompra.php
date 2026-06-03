<?php

class OrdenCompra {
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_ENVIADA   = 'enviada';
    const ESTADO_RECIBIDA  = 'recibida';

    public function __construct(
        public int     $Id              = 0,
        public string  $Fecha           = '',
        public int     $IdProveedor     = 0,
        public int     $IdTrabajador    = 0,
        public float   $Subtotal        = 0.00,
        public float   $Impuesto        = 0.00,
        public float   $Total           = 0.00,
        public string  $Estado          = self::ESTADO_PENDIENTE,
        public string  $FechaEsperada   = '',
        public ?string $FechaRecepcion  = null,
        public ?string $Notas           = null,
        public ?string $CreadoEn        = null,
        public ?string $ActualizadoEn   = null,
    ) {}
}
