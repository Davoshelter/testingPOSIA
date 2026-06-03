<?php

class DevolucionDetalle {
    const MOTIVO_VENCIDO      = 'Producto vencido';
    const MOTIVO_MAL_ESTADO   = 'Producto en mal estado';
    const MOTIVO_EMPAQUE      = 'Empaque dañado';
    const MOTIVO_INCORRECTO   = 'Producto incorrecto';
    const MOTIVO_DECISION     = 'Cambio de decisión';
    const MOTIVO_DEFECTO      = 'Defecto de fábrica';
    const MOTIVO_OTRO         = 'Otro';

    public function __construct(
        public int   $Id             = 0,
        public int   $IdDevolucion   = 0,
        public int   $IdProducto     = 0,
        public int   $Cantidad       = 0,
        public float $PrecioUnitario = 0.00,
        public float $Subtotal       = 0.00,
        public string $Motivo        = self::MOTIVO_OTRO,
    ) {}
}
