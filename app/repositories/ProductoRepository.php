<?php
/**
 * Patrón Repository (segundo patrón de diseño del proyecto).
 * Concentra TODO el acceso a datos de productos en una sola clase:
 * el controlador y el modelo no escriben SQL de productos.
 */
final class ProductoRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Conexion::get();
    }

    /**
     * Devuelve los productos con el nombre de su categoría y todas sus tallas.
     * Se puede filtrar por id de categoría o por nombre de categoría.
     */
    public function todos(?int $categoriaId = null, ?string $nombreCategoria = null): array
    {
        $sql = 'SELECT p.*, c.nombre AS categoria FROM productos p
                LEFT JOIN categorias c ON c.id = p.id_categoria';
        $params = [];

        if ($categoriaId !== null && $categoriaId > 0) {
            $sql .= ' WHERE p.id_categoria = ?';
            $params[] = $categoriaId;
        } elseif ($nombreCategoria !== null && $nombreCategoria !== '') {
            $sql .= ' WHERE c.nombre = ?';
            $params[] = $nombreCategoria;
        }
        $sql .= ' ORDER BY p.id';

        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $this->conTallas($st->fetchAll());
    }

    /** Productos destacados para el carrusel de la portada. */
    public function destacados(int $limite = 3): array
    {
        $st = $this->db->prepare(
            'SELECT p.*, c.nombre AS categoria FROM productos p
             LEFT JOIN categorias c ON c.id = p.id_categoria
             ORDER BY p.id LIMIT ' . max(1, min(20, $limite))
        );
        $st->execute();
        return $this->conTallas($st->fetchAll());
    }

    public function porId(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT p.*, c.nombre AS categoria FROM productos p
             LEFT JOIN categorias c ON c.id = p.id_categoria
             WHERE p.id = ? LIMIT 1'
        );
        $st->execute([$id]);
        $producto = $st->fetch();
        if (!$producto) {
            return null;
        }
        $producto['tallas'] = $this->tallas($id);
        return $producto;
    }

    /** Tallas y stock de un producto. */
    public function tallas(int $idProducto): array
    {
        $st = $this->db->prepare(
            'SELECT id, talla, color, stock FROM producto_tallas
             WHERE id_producto = ? ORDER BY id'
        );
        $st->execute([$idProducto]);
        return $st->fetchAll();
    }

    /**
     * Añade a cada producto su array de tallas con una sola consulta extra
     * (evita el problema N+1 de consultas).
     */
    private function conTallas(array $productos): array
    {
        if (!$productos) {
            return [];
        }
        $ids = array_column($productos, 'id');
        $marcadores = implode(',', array_fill(0, count($ids), '?'));
        $st = $this->db->prepare(
            "SELECT id_producto, talla, color, stock FROM producto_tallas
             WHERE id_producto IN ($marcadores) ORDER BY id"
        );
        $st->execute($ids);

        $tallas = [];
        foreach ($st->fetchAll() as $fila) {
            $tallas[(int) $fila['id_producto']][] = $fila;
        }
        foreach ($productos as &$producto) {
            $producto['tallas'] = $tallas[(int) $producto['id']] ?? [];
        }
        unset($producto);
        return $productos;
    }

    public function crear(string $nombre, ?string $descripcion, float $precio, string $imagen, ?int $categoria, ?float $precioAnterior = null): int
    {
        $st = $this->db->prepare(
            'INSERT INTO productos (nombre, descripcion, precio, precio_anterior, imagen, id_categoria)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $nombre,
            $descripcion,
            number_format($precio, 2, '.', ''),
            $precioAnterior !== null ? number_format($precioAnterior, 2, '.', '') : null,
            $imagen,
            $categoria,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, string $nombre, ?string $descripcion, float $precio, string $imagen, ?int $categoria, ?float $precioAnterior = null): bool
    {
        $st = $this->db->prepare(
            'UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, precio_anterior = ?, imagen = ?, id_categoria = ?
             WHERE id = ?'
        );
        return $st->execute([
            $nombre,
            $descripcion,
            number_format($precio, 2, '.', ''),
            $precioAnterior !== null ? number_format($precioAnterior, 2, '.', '') : null,
            $imagen,
            $categoria,
            $id,
        ]);
    }

    /** Reemplaza las tallas de un producto por las recibidas desde el formulario. */
    public function guardarTallas(int $idProducto, array $tallas): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM producto_tallas WHERE id_producto = ?')->execute([$idProducto]);
            $st = $this->db->prepare(
                'INSERT INTO producto_tallas (id_producto, talla, color, stock) VALUES (?, ?, ?, ?)'
            );
            foreach ($tallas as $talla) {
                $st->execute([
                    $idProducto,
                    $talla['talla'],
                    $talla['color'],
                    (int) $talla['stock'],
                ]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Elimina el producto y sus tallas.
     * Si el producto ya aparece en pedidos, la FK lo impide y se lanza excepción.
     */
    public function eliminar(int $idProducto): bool
    {
        $this->db->beginTransaction();
        try {
            $this->db->prepare('DELETE FROM producto_tallas WHERE id_producto = ?')->execute([$idProducto]);
            $st = $this->db->prepare('DELETE FROM productos WHERE id = ?');
            $st->execute([$idProducto]);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function contar(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM productos')->fetchColumn();
    }
}
