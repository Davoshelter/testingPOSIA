<?php
require_once ROOT . '/model/DB.php';

class MetodoPagoService {

    public static function listar(): array {
        return DB::call('sp_metodopago_Listar');
    }

    public static function toggleActivo(int $id, bool $activo): void {
        DB::call('sp_metodopago_ToggleActivo', [$id, (int) $activo]);
    }

    public static function actualizarDetalles(int $id, array $d, string $qrAccion): void {
        $qr = match ($qrAccion) {
            'quitar'     => '',
            'actualizar' => $d['ImagenQR'],
            default      => null,
        };

        DB::call('sp_metodopago_ActualizarDetalles', [
            $id,
            $d['Nombre'],
            $d['Banco'],
            $d['NombreCuenta'],
            $d['NumeroCuenta'],
            $d['Titular'],
            $qr,
        ]);
    }
}
