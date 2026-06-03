<?php

class Rol {
    public function __construct(
        public int     $Id            = 0,
        public string  $Nombre        = '',
        public ?string $Descripcion   = null,
        public string  $Color         = '',
        public bool    $EsSistema     = false,
        public ?string $CreadoEn      = null,
        public ?string $ActualizadoEn = null,
    ) {}
}
