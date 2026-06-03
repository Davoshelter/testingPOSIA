<?php

class MetodoPago {
    const CLAVE_EFECTIVO      = 'efectivo';
    const CLAVE_TARJETA       = 'tarjeta';
    const CLAVE_TRANSFERENCIA = 'transferencia';
    const CLAVE_QR            = 'qr';
    const CLAVE_DELIVERY      = 'delivery';

    public function __construct(
        public int     $Id             = 0,
        public string  $Clave          = '',
        public string  $Nombre         = '',
        public ?string $Icono          = null,
        public bool    $Activo         = false,
        public ?string $Banco          = null,
        public ?string $NombreCuenta   = null,
        public ?string $NumeroCuenta   = null,
        public ?string $Titular        = null,
        public ?string $ImagenQR       = null,
        public ?string $CreadoEn       = null,
        public ?string $ActualizadoEn  = null,
    ) {}
}
