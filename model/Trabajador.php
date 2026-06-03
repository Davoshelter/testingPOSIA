<?php

class Trabajador {
    const ESTADO_ACTIVO   = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

    public function __construct(
        public int     $Id            = 0,
        public string  $Nombre        = '',
        public int     $IdRol         = 0,
        public ?string $Email         = null,
        public string  $Password      = '',
        public ?string $Telefono      = null,
        public ?string $Direccion     = null,
        public string  $Estado        = self::ESTADO_ACTIVO,
        public string  $FechaIngreso  = '',
        public float   $Salario       = 0.0,
        public ?string $Avatar        = null,
        public ?string $ColorAvatar   = null,
        public ?string $CreadoEn      = null,
        public ?string $ActualizadoEn = null,
    ) {}
}
