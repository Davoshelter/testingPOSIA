<?php

class HistorialTipoCambio {
    public function __construct(
        public int     $Id                 = 0,
        public float   $TipoCambioAnterior = 0.0000,
        public float   $TipoCambioNuevo    = 0.0000,
        public ?string $Fecha              = null,
        public ?int    $IdTrabajador       = null,
        public ?string $CreadoEn           = null,
    ) {}
}
