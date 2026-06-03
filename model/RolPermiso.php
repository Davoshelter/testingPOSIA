<?php

class RolPermiso {
    public function __construct(
        public int  $Id       = 0,
        public int  $IdRol    = 0,
        public int  $IdModulo = 0,
        public bool $Leer     = false,
        public bool $Crear    = false,
        public bool $Editar   = false,
        public bool $Eliminar = false,
    ) {}
}
