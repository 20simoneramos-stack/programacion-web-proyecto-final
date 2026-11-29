<?php
/**
 * Modelo de categorías (Playeras, Hoodies, Sudaderas...).
 * Todas las consultas usan sentencias preparadas.
 */
class Categoria
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Conexion::get();
    }

    public function todos(): array
    {
        return $this->db->query(
            'SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.id_categoria = c.id) AS total_productos
             FROM categorias c ORDER BY c.id'
        )->fetchAll();
    }

    public function porId(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM categorias WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Busca por nombre; es la clave que usan las rutas del menú. */
    public function porNombre(string $nombre): ?array
    {
        $st = $this->db->prepare('SELECT * FROM categorias WHERE nombre = ? LIMIT 1');
        $st->execute([$nombre]);
        return $st->fetch() ?: null;
    }

    public function crear(string $nombre): int
    {
        $st = $this->db->prepare('INSERT INTO categorias (nombre) VALUES (?)');
        $st->execute([$nombre]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, string $nombre): bool
    {
        $st = $this->db->prepare('UPDATE categorias SET nombre = ? WHERE id = ?');
        return $st->execute([$nombre, $id]);
    }

    /** No borramos categorías que todavía tienen productos (integridad referencial). */
    public function eliminar(int $id): bool
    {
        $st = $this->db->prepare('SELECT COUNT(*) FROM productos WHERE id_categoria = ?');
        $st->execute([$id]);
        if ((int) $st->fetchColumn() > 0) {
            return false;
        }
        $st = $this->db->prepare('DELETE FROM categorias WHERE id = ?');
        return $st->execute([$id]);
    }

    public function contar(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM categorias')->fetchColumn();
    }
}
