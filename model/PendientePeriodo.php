<?php

class PendientePeriodo {
    public function __construct(
        public int     $Id           = 0,
        public string  $Periodo      = '',
        public string  $Etiqueta     = '',
        public float   $IngresoBruto = 0.00,
        public float   $Ahorros      = 0.00,
        public float   $Gastos       = 0.00,
        public float   $Facturas     = 0.00,
        public float   $Alquiler     = 0.00,
        public float   $TotalFijo    = 0.00,
        public float   $Sobrante     = 0.00,
        public ?string $Notas        = null,
        public ?string $CerradoEn    = null,
        public ?string $CreadoEn     = null,
    ) {}
}
