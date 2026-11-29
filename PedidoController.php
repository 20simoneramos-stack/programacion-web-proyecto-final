<?php
/** Historial de pedidos del cliente (y detalle, con control de acceso). */
class PedidoController extends Controller
{
    public function mis(): void
    {
        $this->requiereCliente();
        $this->vista('pedidos/mis', [
            'pedidos' => (new Pedido())->porUsuario((int) $_SESSION['usuario']['id']),
            'titulo' => 'Mis pedidos',
        ]);
    }

    public function ver(): void
    {
        $this->requiereCliente();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $pedido = $id ? (new Pedido())->porId((int) $id) : null;

        // Un cliente solo puede ver sus propios pedidos.
        if (!$pedido || (int) $pedido['id_usuario'] !== (int) $_SESSION['usuario']['id']) {
            flash('Pedido no encontrado.', 'danger');
            $this->redirigir('pedido', 'mis');
        }

        $this->vista('pedidos/ver', [
            'pedido' => $pedido,
            'detalles' => (new Pedido())->detalles((int) $pedido['id']),
            'titulo' => 'Pedido #' . $pedido['id'],
        ]);
    }
}
