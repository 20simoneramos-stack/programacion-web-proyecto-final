<?php
/**
 * Patrón Singleton: una sola conexión PDO compartida por toda la aplicación.
 * El constructor es privado para que nadie pueda crear otra instancia.
 */
final class Conexion
{
    private static ?PDO $instancia = null;

    private function __construct()
    {
    }

    // Evita clonar la única instancia.
    private function __clone()
    {
    }

    public static function get(): PDO
    {
        if (self::$instancia === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NOMBRE . ';charset=utf8mb4';
            self::$instancia = new PDO($dsn, DB_USUARIO, DB_CLAVE, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$instancia;
    }
}
