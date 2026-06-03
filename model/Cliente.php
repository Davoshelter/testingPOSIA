<?php

class Cliente {
    const TIPO_NORMAL    = 'normal';
    const TIPO_FRECUENTE = 'frecuente';
    const TIPO_VIP       = 'vip';

    public function __construct(
        public int     $Id             = 0,
        public string  $Nombre         = '',
        public ?string $Email          = null,
        public ?string $Telefono       = null,
        public ?string $CI             = null,
        public ?string $Direccion      = null,
        public string  $Tipo           = self::TIPO_NORMAL,
        public int     $Puntos         = 0,
        public int     $TotalCompras   = 0,
        public float   $TotalGastado   = 0.0,
        public string  $FechaRegistro  = '',
        public ?string $CreadoEn       = null,
        public ?string $ActualizadoEn  = null,
    ) {}
}
