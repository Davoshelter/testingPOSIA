<?php

class OrdenCompraDetalle {
    public function __construct(
        public int   $Id            = 0,
        public int   $IdOrdenCompra = 0,
        public int   $IdProducto    = 0,
        public int   $Cantidad      = 0,
        public float $CostoUnitario = 0.00,
        public float $Subtotal      = 0.00,
    ) {}
}
