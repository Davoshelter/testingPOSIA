<?php

class CotizacionDetalle {
    public function __construct(
        public int   $Id             = 0,
        public int   $IdCotizacion   = 0,
        public int   $IdProducto     = 0,
        public int   $Cantidad       = 0,
        public float $PrecioUnitario = 0.00,
        public float $Descuento      = 0.00,
        public float $Subtotal       = 0.00,
    ) {}
}
