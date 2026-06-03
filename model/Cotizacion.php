<?php

class Cotizacion {
    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_ACEPTADA  = 'aceptada';
    const ESTADO_RECHAZADA = 'rechazada';
    const ESTADO_VENCIDA   = 'vencida';

    const PLANTILLA_T1 = 'T1';
    const PLANTILLA_T2 = 'T2';
    const PLANTILLA_T3 = 'T3';
    const PLANTILLA_T4 = 'T4';
    const PLANTILLA_T5 = 'T5';
    const PLANTILLA_T6 = 'T6';

    public function __construct(
        public int     $Id               = 0,
        public string  $Numero           = '',
        public ?int    $IdCliente        = null,
        public string  $ClienteNombre    = '',
        public ?string $ClienteCI        = null,
        public ?string $ClienteTelefono  = null,
        public ?string $ClienteEmail     = null,
        public float   $DescuentoGlobal  = 0.0,
        public float   $Subtotal         = 0.0,
        public float   $MontoDescuento   = 0.0,
        public float   $Total            = 0.0,
        public float   $TotalMonedaLocal = 0.0,
        public float   $TipoCambio       = 0.0,
        public string  $MonedaLocal      = '',
        public int     $DiasValidez      = 0,
        public string  $FechaVencimiento = '',
        public ?string $Notas            = null,
        public string  $Estado           = self::ESTADO_PENDIENTE,
        public string  $FechaCreacion    = '',
        public int     $IdTrabajador     = 0,
        public string  $Plantilla        = self::PLANTILLA_T1,
        public ?string $HashQR           = null,
        public ?string $CreadoEn         = null,
        public ?string $ActualizadoEn    = null,
    ) {}
}
