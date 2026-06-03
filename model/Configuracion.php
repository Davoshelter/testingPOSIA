<?php

class Configuracion {
    const PLANTILLA_T1 = 'T1';
    const PLANTILLA_T2 = 'T2';
    const PLANTILLA_T3 = 'T3';
    const PLANTILLA_T4 = 'T4';
    const PLANTILLA_T5 = 'T5';
    const PLANTILLA_T6 = 'T6';

    public function __construct(
        public int     $Id                   = 1,
        public string  $Nombre               = '',
        public ?string $RazonSocial          = null,
        public ?string $Ruc                  = null,
        public ?string $Direccion            = null,
        public ?string $Ciudad               = null,
        public ?string $Pais                 = null,
        public ?string $Telefono             = null,
        public ?string $Celular              = null,
        public ?string $Email                = null,
        public ?string $SitioWeb             = null,
        public ?string $RegimenTributario    = null,
        public ?string $LogoImagen           = null,
        public float   $Iva                  = 0.0,
        public string  $PrefijoFactura       = '',
        public int     $SecuencialFactura    = 0,
        public int     $SecuencialCotizacion = 0,
        public string  $MonedaBase           = '',
        public string  $SimboloMoneda        = '',
        public string  $MonedaVisualizacion  = '',
        public float   $TipoCambio           = 0.0,
        public ?string $MensajeRecibo        = null,
        public ?string $PieFactura           = null,
        public string  $PlantillaRecibo      = self::PLANTILLA_T1,
        public string  $PlantillaCotizacion  = self::PLANTILLA_T1,
        public string  $CodigoPaisWhatsapp   = '',
        public ?string $MensajeWhatsapp      = null,
        public ?string $ClaveFirmaDigital    = null,
        public ?string $CreadoEn             = null,
        public ?string $ActualizadoEn        = null,
    ) {}
}
