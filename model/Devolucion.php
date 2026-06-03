<?php

class Devolucion {
    const METODO_EFECTIVO      = 'efectivo';
    const METODO_TARJETA       = 'tarjeta';
    const METODO_TRANSFERENCIA = 'transferencia';

    const ESTADO_PROCESADA = 'procesada';
    const ESTADO_PENDIENTE = 'pendiente';

    public function __construct(
        public int     $Id              = 0,
        public string  $Fecha           = '',
        public int     $IdVenta         = 0,
        public int     $IdTrabajador    = 0,
        public float   $Total           = 0.00,
        public string  $MetodoReembolso = self::METODO_EFECTIVO,
        public bool    $Reingreso       = false,
        public string  $Estado          = self::ESTADO_PROCESADA,
        public ?string $Notas           = null,
        public ?string $CreadoEn        = null,
    ) {}
}
