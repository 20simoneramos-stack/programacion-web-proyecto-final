<?php
/**
 * Modelo de usuarios: registro, consultas y listado.
 * Las contraseñas nunca se guardan en claro: se usa password_hash().
 */
class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Conexion::get();
    }

    /** Busca un usuario por su correo (para el login y para validar duplicados). */
    public function buscarPorCorreo(string $correo): ?array
    {
        $st = $this->db->prepare('SELECT * FROM usuarios WHERE correo = ? LIMIT 1');
        $st->execute([$correo]);
        return $st->fetch() ?: null;
    }

    /** Busca un usuario por id. */
    public function porId(int $id): ?array
    {
        $st = $this->db->prepare('SELECT id, nombre, correo, rol FROM usuarios WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Crea un cliente nuevo con contraseña cifrada. */
    public function registrar(string $nombre, string $correo, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $this->db->prepare(
            'INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (?, ?, ?, "cliente")'
        );
        $st->execute([$nombre, $correo, $hash]);
        return (int) $this->db->lastInsertId();
    }

    /** Listado simple de usuarios (útil para el panel). */
    public function todos(): array
    {
        return $this->db->query('SELECT id, nombre, correo, rol FROM usuarios ORDER BY id')->fetchAll();
    }
}
