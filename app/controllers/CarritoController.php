<?php
/**
 * Carrito y confirmación de pedido.
 * El carrito vive en localStorage (JavaScript); el servidor NUNCA confía en él:
 * valida productos, tallas, cantidades y precios contra la base de datos.
 */
class CarritoController extends Controller
{
    /** Muestra el carrito (requiere login). */
    public function ver(): void
    {
        $this->requiereCliente();
        $this->vista('carrito/ver', [
            'titulo' => 'Mi carrito',
            'datos' => [
                'nombre' => $_SESSION['usuario']['nombre'],
                'correo' => (new Usuario())->porId((int) $_SESSION['usuario']['id'])['correo'] ?? '',
            ],
        ]);
    }

    /** Confirma el pedido con transacción y descuento de stock. */
    public function confirmar(): void
    {
        $this->requiereCliente();

        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('carrito', 'ver');
        }

        $crudo = $_POST['items'] ?? '[]';
        $items = json_decode(is_string($crudo) ? $crudo : '[]', true);
        $normalizados = [];

        if (!is_array($items) || count($items) === 0 || count($items) > 20) {
            flash('Tu carrito está vacío o tiene demasiados artículos.', 'warning');
            $this->redirigir('carrito', 'ver');
        }

        foreach ($items as $item) {
            if (!is_array($item)) {
                flash('El carrito no es válido.', 'danger');
                $this->redirigir('carrito', 'ver');
            }
            $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
            $cantidad = filter_var($item['cantidad'] ?? null, FILTER_VALIDATE_INT);
            $talla = trim((string) ($item['talla'] ?? ''));
            if (!$id || $id <= 0 || !preg_match('/^[A-Za-z0-9]{1,10}$/', $talla)) {
                flash('Hay un artículo con datos inválidos.', 'danger');
                $this->redirigir('carrito', 'ver');
            }
            if (!$cantidad || $cantidad < 1 || $cantidad > 10) {
                flash('La cantidad debe estar entre 1 y 10.', 'danger');
                $this->redirigir('carrito', 'ver');
            }
            $normalizados[] = ['id' => (int) $id, 'talla' => strtoupper($talla), 'cantidad' => (int) $cantidad];
        }

        // El servidor vuelve a comprobar el stock real, aunque el select esté limitado.
        $modeloProducto = new Producto();
        foreach ($normalizados as $item) {
            $stock = 0;
            foreach ($modeloProducto->tallas($item['id']) as $fila) {
                if ($fila['talla'] === $item['talla']) {
                    $stock = (int) $fila['stock'];
                    break;
                }
            }
            if ($stock < 1) {
                flash('La talla ' . $item['talla'] . ' está agotada.', 'danger');
                $this->redirigir('carrito', 'ver');
            }
            if ($item['cantidad'] > $stock) {
                flash('Solo hay ' . $stock . ' unidades disponibles de la talla ' . $item['talla'] . '.', 'danger');
                $this->redirigir('carrito', 'ver');
            }
        }

        try {
            $idPedido = (new Pedido())->crear((int) $_SESSION['usuario']['id'], $normalizados);
            flash('Pedido confirmado. ¡Gracias por tu compra!', 'success');
            $this->redirigir('carrito', 'confirmado', ['id' => $idPedido]);
        } catch (Throwable $e) {
            // El detalle técnico se guarda en el log; nunca se muestra al usuario.
            error_log('Error al confirmar pedido: ' . $e->getMessage()
                . ' en ' . $e->getFile() . ':' . $e->getLine());
            $mensaje = $e instanceof PDOException
                ? 'No se pudo confirmar el pedido. Inténtalo de nuevo más tarde.'
                : 'No se pudo confirmar el pedido: ' . $e->getMessage();
            flash($mensaje, 'danger');
            $this->redirigir('carrito', 'ver');
        }
    }

    /** Pantalla de éxito: limpia el carrito de localStorage. */
    public function confirmado(): void
    {
        $this->requiereCliente();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $pedido = $id ? (new Pedido())->porId((int) $id) : null;

        if (!$pedido || (int) $pedido['id_usuario'] !== (int) $_SESSION['usuario']['id']) {
            $this->redirigir('pedido', 'mis');
        }
        $this->vista('carrito/confirmado', ['pedido' => $pedido, 'titulo' => 'Pedido confirmado']);
    }
}
