<?php
require_once ROOT . '/model/DB.php';

class ConfigService {

    public static function obtener(): array {
        return DB::callOne('sp_config_Obtener') ?? [];
    }

    public static function actualizarNegocio(array $d): void {
        DB::call('sp_config_ActualizarNegocio', [
            $d['Nombre'],
            $d['RazonSocial'],
            $d['Ruc'],
            $d['Direccion'],
            $d['Ciudad'],
            $d['Pais'],
            $d['Telefono'],
            $d['Celular'],
            $d['Email'],
            $d['SitioWeb'],
            $d['RegimenTributario'],
        ]);
    }

    public static function actualizarLogo(?string $ruta): void {
        DB::call('sp_config_ActualizarLogo', [$ruta]);
    }

    public static function actualizarDivisa(float $tc, string $monedaVis, string $simbolo, int $idTrabajador): void {
        DB::call('sp_config_ActualizarDivisa', [$tc, $monedaVis, $simbolo, $idTrabajador]);
    }

    public static function actualizarFacturacion(float $iva, string $prefijo, int $secuencial): void {
        DB::call('sp_config_ActualizarFacturacion', [$iva, $prefijo, $secuencial]);
    }

    public static function actualizarMensajes(string $msgRecibo, string $pie, string $msgWa, string $codigoPais): void {
        DB::call('sp_config_ActualizarMensajes', [$msgRecibo, $pie, $msgWa, $codigoPais]);
    }

    public static function actualizarMensajesRecibo(string $msgRecibo, string $pie): void {
        $cfg = Session::getConfig();
        DB::call('sp_config_ActualizarMensajes', [
            $msgRecibo,
            $pie,
            $cfg['MensajeWhatsapp']    ?? '',
            $cfg['CodigoPaisWhatsapp'] ?? '591',
        ]);
    }

    public static function actualizarWhatsapp(string $msgWa, string $codigoPais): void {
        $cfg = Session::getConfig();
        DB::call('sp_config_ActualizarMensajes', [
            $cfg['MensajeRecibo'] ?? '',
            $cfg['PieFactura']    ?? '',
            $msgWa,
            $codigoPais,
        ]);
    }

    public static function actualizarPlantillaRecibo(string $plantilla): void {
        DB::call('sp_config_ActualizarPlantillaRecibo', [$plantilla]);
    }

    public static function actualizarPlantillaCotizacion(string $plantilla): void {
        DB::call('sp_config_ActualizarPlantillaCotizacion', [$plantilla]);
    }
}
