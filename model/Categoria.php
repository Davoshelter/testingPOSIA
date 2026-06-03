<?php

class Categoria {
    public function __construct(
        public int     $Id            = 0,
        public string  $Nombre        = '',
        public ?string $Descripcion   = null,
        public string  $Icono         = '',
        public string  $Color         = '',
        public ?string $ColorFondo    = null,
        public ?string $CreadoEn      = null,
        public ?string $ActualizadoEn = null,
    ) {}
}
