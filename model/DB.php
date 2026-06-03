<?php

class DB {
    private static ?PDO $conexion = null;

    private static function conectar(): PDO {
        if (self::$conexion === null) {
            self::$conexion = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$conexion;
    }

    /** Ejecuta un stored procedure y devuelve todos los registros. */
    public static function call(string $proc, array $params = []): array {
        $pdo  = self::conectar();
        $ph   = $params ? implode(',', array_fill(0, count($params), '?')) : '';
        $stmt = $pdo->prepare("CALL {$proc}({$ph})");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();
        return $rows;
    }

    /** Ejecuta un stored procedure y devuelve el primer registro (o null). */
    public static function callOne(string $proc, array $params = []): ?array {
        $rows = self::call($proc, $params);
        return $rows[0] ?? null;
    }

    /** Ejecuta una consulta SQL genérica (DML) y devuelve la cantidad de filas afectadas. */
    public static function execute(string $sql, array $params = []): int {
        $pdo  = self::conectar();
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $count = $stmt->rowCount();
        $stmt->closeCursor();
        return $count;
    }
}
