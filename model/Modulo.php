<?php

class Modulo {
    const CLAVE_DASHBOARD  = 'dashboard';
    const CLAVE_POS        = 'pos';
    const CLAVE_CAJA       = 'caja';
    const CLAVE_PRODUCTS   = 'products';
    const CLAVE_INVENTORY  = 'inventory';
    const CLAVE_CATEGORIES = 'categories';
    const CLAVE_WORKERS    = 'workers';
    const CLAVE_CUSTOMERS  = 'customers';
    const CLAVE_SUPPLIERS  = 'suppliers';
    const CLAVE_PURCHASES  = 'purchases';
    const CLAVE_RETURNS    = 'returns';
    const CLAVE_SALES      = 'sales';
    const CLAVE_REPORTS    = 'reports';
    const CLAVE_QUOTATIONS = 'quotations';
    const CLAVE_PENDIENTES = 'pendientes';
    const CLAVE_ROLES      = 'roles';
    const CLAVE_CONFIG     = 'config';

    public function __construct(
        public int    $Id     = 0,
        public string $Clave  = '',
        public string $Nombre = '',
        public int    $Orden  = 0,
    ) {}
}
