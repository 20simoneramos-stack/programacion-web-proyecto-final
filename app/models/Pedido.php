<?php
/**
 * Modelo de pedidos.
 * La confirmación de un pedido se hace dentro de una TRANSACCIÓN:
 * se bloquean las filas de stock, se valida, se descuenta y se guarda
 * la cabecera + el detalle. Si algo falla, se revierte todo (rollback).
 */
class Pedido
{
    private PDO $db;

    /** Estados permitidos (lista blanca para evitar valores arbitrarios). */
    public const ESTADOS = ['pendiente', 'pagado', 'enviado', 'entregado', 'cancelado'];

    public function __construct()
    {
        $this->db = Conexion::get();
    }

    /**
     * Crea un pedido.
     * @param array $items Cada item: ['id' => int, 'talla' => string, 'cantidad' => int]
     * @return int Id del pedido creado.
     */
    public function crear(int $idUsuario, array $items): int
    {
        if ($idUsuario <= 0 || empty($items) || count($items) > 20) {
            throw new InvalidArgumentException('El carrito no es válido.');
        }

        $this->db->beginTransaction();
        try {
            $consultar = $this->db->prepare(
                'SELECT pt.id AS talla_id, pt.stock, p.precio, p.nombre
                 FROM producto_tallas pt
                 INNER JOIN productos p ON p.id = pt.id_producto
                 WHERE p.id = ? AND pt.talla = ? FOR UPDATE'
            );
            $descontar = $this->db->prepare('UPDATE producto_tallas SET stock = stock - ? WHERE id = ?');
            $detalle = $this->db->prepare(
                'INSERT INTO detalle_pedido (id_pedido, id_producto, talla, cantidad, precio)
                 VALUES (?, ?, ?, ?, ?)'
            );

            $total = 0.0;
            $lineas = [];
            foreach ($items as $item) {
                $idProducto = (int) ($item['id'] ?? 0);
                $talla = trim((string) ($item['talla'] ?? ''));
                $cantidad = (int) ($item['cantidad'] ?? 0);

                if ($idProducto <= 0 || $talla === '' || $cantidad < 1 || $cantidad > 20) {
                    throw new InvalidArgumentException('Hay un artículo con datos inválidos.');
                }

                $consultar->execute([$idProducto, $talla]);
                $fila = $consultar->fetch();
                if (!$fila) {
                    throw new RuntimeException('Uno de los productos o tallas ya no existe.');
                }
                if ((int) $fila['stock'] < $cantidad) {
                    throw new RuntimeException('No hay stock suficiente de ' . $fila['nombre'] . ' (' . $talla . ').');
                }

                $descontar->execute([$cantidad, (int) $fila['talla_id']]);
                $subtotal = (float) $fila['precio'] * $cantidad;
                $total += $subtotal;
                $lineas[] = [
                    'id_producto' => $idProducto,
                    'talla' => $talla,
                    'cantidad' => $cantidad,
                    'precio' => number_format((float) $fila['precio'], 2, '.', ''),
                ];
            }

            $cabecera = $this->db->prepare(
                'INSERT INTO pedidos (id_usuario, fecha, total, estado) VALUES (?, NOW(), ?, "pendiente")'
            );
            $cabecera->execute([$idUsuario, number_format($total, 2, '.', '')]);
            $idPedido = (int) $this->db->lastInsertId();

            foreach ($lineas as $linea) {
                $detalle->execute([
                    $idPedido,
                    $linea['id_producto'],
                    $linea['talla'],
                    $linea['cantidad'],
                    $linea['precio'],
                ]);
            }

            $this->db->commit();
            return $idPedido;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Pedidos de un cliente (para "Mis pedidos" y la API). */
    public function porUsuario(int $idUsuario): array
    {
        $st = $this->db->prepare(
            'SELECT pe.*, u.nombre AS cliente,
                    (SELECT COUNT(*) FROM detalle_pedido d WHERE d.id_pedido = pe.id) AS articulos
             FROM pedidos pe INNER JOIN usuarios u ON u.id = pe.id_usuario
             WHERE pe.id_usuario = ? ORDER BY pe.id DESC'
        );
        $st->execute([$idUsuario]);
        return $st->fetchAll();
    }

    /** Todos los pedidos (solo administrador). */
    public function todos(?string $estado = null): array
    {
        $sql = 'SELECT pe.*, u.nombre AS cliente,
                       (SELECT COUNT(*) FROM detalle_pedido d WHERE d.id_pedido = pe.id) AS articulos
                FROM pedidos pe INNER JOIN usuarios u ON u.id = pe.id_usuario';
        $params = [];
        if ($estado !== null && in_array($estado, self::ESTADOS, true)) {
            $sql .= ' WHERE pe.estado = ?';
            $params[] = $estado;
        }
        $sql .= ' ORDER BY pe.id DESC';
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function porId(int $id): ?array
    {
        $st = $this->db->prepare(
            'SELECT pe.*, u.nombre AS cliente, u.correo
             FROM pedidos pe INNER JOIN usuarios u ON u.id = pe.id_usuario
             WHERE pe.id = ? LIMIT 1'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Líneas de un pedido con el nombre actual del producto. */
    public function detalles(int $idPedido): array
    {
        $st = $this->db->prepare(
            'SELECT d.*, p.nombre AS producto, p.imagen
             FROM detalle_pedido d
             LEFT JOIN productos p ON p.id = d.id_producto
             WHERE d.id_pedido = ? ORDER BY d.id'
        );
        $st->execute([$idPedido]);
        return $st->fetchAll();
    }

    /** Cambia el estado del pedido. Solo acepta estados de la lista blanca. */
    public function cambiarEstado(int $id, string $estado): bool
    {
        if (!in_array($estado, self::ESTADOS, true)) {
            return false;
        }
        $st = $this->db->prepare('UPDATE pedidos SET estado = ? WHERE id = ?');
        return $st->execute([$estado, $id]);
    }

    public function contarPendientes(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'")->fetchColumn();
    }

    public function totalVentas(): float
    {
        $valor = $this->db->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado <> 'cancelado'")->fetchColumn();
        return (float) $valor;
    }
}
