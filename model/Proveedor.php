<?php

class Proveedor {
    const CONDICION_7_DIAS  = '7 días';
    const CONDICION_15_DIAS = '15 días';
    const CONDICION_30_DIAS = '30 días';
    const CONDICION_45_DIAS = '45 días';
    const CONDICION_60_DIAS = '60 días';
    const CONDICION_CONTADO = 'Contado';

    const ESTADO_ACTIVO   = 'activo';
    const ESTADO_INACTIVO = 'inactivo';

    public function __construct(
        public int     $Id             = 0,
        public string  $Nombre         = '',
        public ?string $Contacto       = null,
        public ?string $Ruc            = null,
        public ?string $Email          = null,
        public ?string $Telefono       = null,
        public ?string $Direccion      = null,
        public string  $CondicionPago  = self::CONDICION_30_DIAS,
        public string  $Estado         = self::ESTADO_ACTIVO,
        public ?string $CreadoEn       = null,
        public ?string $ActualizadoEn  = null,
    ) {}
}
