<?php

class Session {

    private const TIMEOUT      = 1800; // 30 minutos de inactividad
    private const ADMIN_ROL_ID = 1;    // Administrador — rol inmutable

    // ── Ciclo de vida ────────────────────────────────────────────────────

    public static function iniciar(): void {
        if (session_status() === PHP_SESSION_NONE) {
            // Prevenir session fixation: rechaza IDs no reconocidos por el servidor
            ini_set('session.use_strict_mode', '1');

            // Hardening de la cookie: inaccesible desde JS, solo same-site
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'domain'   => '',
                'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,   // JS no puede leer la cookie (bloquea XSS)
                'samesite' => 'Strict', // navegador no la envía en requests cross-site (bloquea CSRF)
            ]);

            session_start();
        }

        if (self::isLoggedIn()) {
            if (!self::verificarUserAgent()) {
                self::logout();
                return; // index.php detecta !isLoggedIn() y redirige al login
            }
            self::checkTimeout();
        }
    }

    public static function login(array $datos): void {
        session_regenerate_id(true);

        $_SESSION['id']                = (int)$datos['id'];
        $_SESSION['nombre']            = $datos['nombre'];
        $_SESSION['avatar']            = $datos['avatar']   ?? '??';
        $_SESSION['color']             = $datos['color']    ?? '#3b82f6';
        $_SESSION['idRol']             = (int)$datos['idRol'];
        $_SESSION['rol']               = $datos['rol'];
        $_SESSION['permisos']          = $datos['permisos'] ?? [];
        $_SESSION['_ultima_actividad'] = time();
        $_SESSION['_csrf']             = bin2hex(random_bytes(32));
        $_SESSION['_user_agent']       = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    public static function logout(): void {
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', [
                'expires'  => time() - 3600,
                'path'     => '/',
                'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
        }
        session_unset();
        session_destroy();
    }

    // ── Estado ───────────────────────────────────────────────────────────

    public static function isLoggedIn(): bool {
        return isset($_SESSION['id']) && $_SESSION['id'] > 0;
    }

    private static function checkTimeout(): void {
        if (!isset($_SESSION['_ultima_actividad'])) {
            self::logout();
            return;
        }

        if ((time() - $_SESSION['_ultima_actividad']) > self::TIMEOUT) {
            self::logout();
            return; // index.php detecta !isLoggedIn() y redirige al login
        }

        $_SESSION['_ultima_actividad'] = time();
    }

    private static function verificarUserAgent(): bool {
        if (!isset($_SESSION['_user_agent'])) {
            return false;
        }
        $actual = hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '');
        return hash_equals($_SESSION['_user_agent'], $actual);
    }

    // ── CSRF ─────────────────────────────────────────────────────────────

    public static function getCsrfToken(): string {
        return $_SESSION['_csrf'] ?? '';
    }

    public static function verificarCsrf(string $token): bool {
        $esperado = self::getCsrfToken();
        return $esperado !== '' && hash_equals($esperado, $token);
    }

    // ── Lectura de datos ─────────────────────────────────────────────────

    public static function get(string $clave, mixed $default = null): mixed {
        return $_SESSION[$clave] ?? $default;
    }

    public static function getId(): int {
        return (int)($_SESSION['id'] ?? 0);
    }

    public static function getNombre(): string {
        return $_SESSION['nombre'] ?? '';
    }

    public static function getAvatar(): string {
        return $_SESSION['avatar'] ?? '??';
    }

    public static function getColor(): string {
        return $_SESSION['color'] ?? '#3b82f6';
    }

    public static function getIdRol(): int {
        return (int)($_SESSION['idRol'] ?? 0);
    }

    public static function getRol(): string {
        return $_SESSION['rol'] ?? '';
    }

    // ── Roles ────────────────────────────────────────────────────────────

    public static function esAdmin(): bool {
        return self::getIdRol() === self::ADMIN_ROL_ID;
    }

    public static function tieneRol(string $nombre): bool {
        return strtolower(self::getRol()) === strtolower($nombre);
    }

    // ── Permisos ─────────────────────────────────────────────────────────

    public static function puede(string $modulo, string $accion = 'leer'): bool {
        return $_SESSION['permisos'][$modulo][$accion] ?? false;
    }

    public static function getPermisos(): array {
        return $_SESSION['permisos'] ?? [];
    }

    // ── Configuración del negocio (caché en sesión) ───────────────────────

    public static function getConfig(): array {
        return $_SESSION['config'] ?? [];
    }

    public static function setConfig(array $config): void {
        $_SESSION['config'] = $config;
    }
}
