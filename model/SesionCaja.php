<?php

class SesionCaja {
    const ESTADO_ABIERTA = 'abierta';
    const ESTADO_CERRADA = 'cerrada';

    public function __construct(
        public int     $Id             = 0,
        public int     $IdTrabajador   = 0,
        public string  $FechaApertura  = '',
        public ?string $FechaCierre    = null,
        public float   $MontoApertura  = 0.0,
        public array   $ConteoEfectivo = [],
        public ?float  $MontoCierre    = null,
        public ?float  $MontoEsperado  = null,
        public ?float  $Diferencia     = null,
        public string  $Estado         = self::ESTADO_ABIERTA,
        public ?string $Notas          = null,
        public ?string $CreadoEn       = null,
    ) {}
}
