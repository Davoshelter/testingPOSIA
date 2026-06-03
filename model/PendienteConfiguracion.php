<?php

class PendienteConfiguracion {
    public function __construct(
        public int     $Id            = 1,
        public float   $Ahorros       = 0.00,
        public float   $Gastos        = 0.00,
        public float   $Facturas      = 0.00,
        public float   $Alquiler      = 0.00,
        public ?string $ActualizadoEn = null,
    ) {}
}
