<?php
/**
 * Panel de administración: CRUD de productos y categorías,
 * control de stock por talla y gestión del estado de los pedidos.
 * Todas las acciones exigen el rol admin.
 */
class AdminController extends Controller
{
    /** Tablero con resumen. */
    public function index(): void
    {
        $this->requiereAdmin();
        $this->vista('admin/index', [
            'totalProductos' => (new Producto())->contar(),
            'totalCategorias' => (new Categoria())->contar(),
            'pendientes' => (new Pedido())->contarPendientes(),
            'ventas' => (new Pedido())->totalVentas(),
            'titulo' => 'Panel de administración',
        ]);
    }

    /** Listado de productos. */
    public function productos(): void
    {
        $this->requiereAdmin();
        $this->vista('admin/productos', [
            'productos' => (new Producto())->todos(),
            'titulo' => 'Administrar productos',
        ]);
    }

    /** Formulario de alta. */
    public function nuevo(): void
    {
        $this->requiereAdmin();
        $this->vista('admin/producto_form', [
            'producto' => null,
            'tallas' => [],
            'categorias' => (new Categoria())->todos(),
            'titulo' => 'Nuevo producto',
        ]);
    }

    /** Formulario de edición (Precarga el producto y sus tallas). */
    public function editar(): void
    {
        $this->requiereAdmin();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $producto = $id ? (new Producto())->porId((int) $id) : null;
        if (!$producto) {
            flash('Producto no encontrado.', 'danger');
            $this->redirigir('admin', 'productos');
        }
        $porTalla = [];
        foreach ($producto['tallas'] as $fila) {
            $porTalla[$fila['talla']] = $fila;
        }
        $this->vista('admin/producto_form', [
            'producto' => $producto,
            'tallas' => $porTalla,
            'categorias' => (new Categoria())->todos(),
            'titulo' => 'Editar producto',
        ]);
    }

    /** Guarda (crea o actualiza) un producto y sus tallas. */
    public function guardar(): void
    {
        $this->requiereAdmin();
        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('admin', 'productos');
        }

        $id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $nombre = trim(strip_tags($_POST['nombre'] ?? ''));
        $descripcion = trim(strip_tags($_POST['descripcion'] ?? ''));
        $precio = filter_var($_POST['precio'] ?? null, FILTER_VALIDATE_FLOAT);
        $precioAnterior = ($_POST['precio_anterior'] ?? '') === ''
            ? null : filter_var($_POST['precio_anterior'], FILTER_VALIDATE_FLOAT);
        if ($precioAnterior === false || ($precioAnterior !== null && $precioAnterior <= 0)) {
            $precioAnterior = null;
        }
        $categoria = filter_var($_POST['id_categoria'] ?? null, FILTER_VALIDATE_INT);
        $modelo = new Producto();
        $anterior = $id > 0 ? $modelo->porId($id) : null;

        if (strlen($nombre) < 2 || strlen($nombre) > 120 || $precio === false || $precio < 0
            || !$categoria || !(new Categoria())->porId((int) $categoria)) {
            flash('Revisa los datos: nombre, precio y categoría son obligatorios.', 'danger');
            $this->redirigir($id > 0 ? 'admin' : 'admin', $id > 0 ? 'editar' : 'nuevo',
                $id > 0 ? ['id' => $id] : []);
        }

        $errorImagen = '';
        $imagen = $this->subirImagen($_FILES['imagen'] ?? [], $errorImagen);
        if ($errorImagen !== '') {
            flash($errorImagen, 'danger');
            $this->redirigir($id > 0 ? 'admin' : 'admin', $id > 0 ? 'editar' : 'nuevo',
                $id > 0 ? ['id' => $id] : []);
        }
        if ($imagen === null) {
            $imagen = $anterior['imagen'] ?? 'producto-generico.svg';
        }

        // Convertimos las columnas del formulario en filas de la tabla producto_tallas.
        $tallas = [];
        $nombres = $_POST['tallas'] ?? [];
        $stocks = $_POST['stocks'] ?? [];
        $colores = $_POST['colores'] ?? [];
        if (is_array($nombres)) {
            foreach ($nombres as $i => $talla) {
                $talla = strtoupper(trim(strip_tags((string) $talla)));
                if ($talla === '' || !preg_match('/^[A-Z0-9]{1,10}$/', $talla)) {
                    continue;
                }
                $stock = filter_var($stocks[$i] ?? 0, FILTER_VALIDATE_INT);
                $tallas[] = [
                    'talla' => $talla,
                    'color' => mb_substr(trim(strip_tags((string) ($colores[$i] ?? ''))), 0, 30),
                    'stock' => max(0, $stock === false ? 0 : (int) $stock),
                ];
            }
        }

        try {
            if ($anterior) {
                $modelo->actualizar($id, $nombre, $descripcion !== '' ? $descripcion : null,
                    (float) $precio, $imagen, (int) $categoria, $precioAnterior);
                $modelo->guardarTallas($id, $tallas);
                flash('Producto actualizado correctamente.', 'success');
            } else {
                $nuevoId = $modelo->crear($nombre, $descripcion !== '' ? $descripcion : null,
                    (float) $precio, $imagen, (int) $categoria, $precioAnterior);
                $modelo->guardarTallas($nuevoId, $tallas);
                flash('Producto creado correctamente.', 'success');
            }
        } catch (Throwable $e) {
            // Evitamos mostrar SQL crudo: el detalle queda en el log de PHP/Apache.
            error_log('Error al guardar producto: ' . $e->getMessage()
                . ' en ' . $e->getFile() . ':' . $e->getLine());
            flash('No se pudo guardar el producto. Revisa los datos e inténtalo de nuevo.', 'danger');
        }
        $this->redirigir('admin', 'productos');
    }

    /** Elimina un producto (si no está en pedidos). */
    public function eliminar(): void
    {
        $this->requiereAdmin();
        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('admin', 'productos');
        }
        $id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        try {
            if ($id > 0 && (new Producto())->eliminar($id)) {
                flash('Producto eliminado.', 'success');
            } else {
                flash('Producto no encontrado.', 'warning');
            }
        } catch (Throwable $e) {
            flash('No se puede eliminar: ese producto aparece en pedidos anteriores.', 'danger');
        }
        $this->redirigir('admin', 'productos');
    }

    /** CRUD de categorías. */
    public function categorias(): void
    {
        $this->requiereAdmin();
        $this->vista('admin/categorias', [
            'categorias' => (new Categoria())->todos(),
            'titulo' => 'Administrar categorías',
        ]);
    }

    public function guardarCategoria(): void
    {
        $this->requiereAdmin();
        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('admin', 'categorias');
        }
        $id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $nombre = trim(strip_tags($_POST['nombre'] ?? ''));
        $modelo = new Categoria();
        if (strlen($nombre) < 2 || strlen($nombre) > 80) {
            flash('El nombre debe tener entre 2 y 80 caracteres.', 'danger');
        } elseif ($id > 0) {
            $modelo->actualizar($id, $nombre);
            flash('Categoría actualizada.', 'success');
        } else {
            $modelo->crear($nombre);
            flash('Categoría creada.', 'success');
        }
        $this->redirigir('admin', 'categorias');
    }

    public function eliminarCategoria(): void
    {
        $this->requiereAdmin();
        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('admin', 'categorias');
        }
        $id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        if ($id > 0 && (new Categoria())->eliminar($id)) {
            flash('Categoría eliminada.', 'success');
        } else {
            flash('No se puede eliminar: la categoría tiene productos o no existe.', 'warning');
        }
        $this->redirigir('admin', 'categorias');
    }

    /** Lista de todos los pedidos, con filtro opcional por estado. */
    public function pedidos(): void
    {
        $this->requiereAdmin();
        $estado = trim((string) ($_GET['estado'] ?? ''));
        $this->vista('admin/pedidos', [
            'pedidos' => (new Pedido())->todos($estado !== '' ? $estado : null),
            'estadoFiltro' => $estado,
            'titulo' => 'Pedidos',
        ]);
    }

    public function verPedido(): void
    {
        $this->requiereAdmin();
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $pedido = $id ? (new Pedido())->porId((int) $id) : null;
        if (!$pedido) {
            flash('Pedido no encontrado.', 'danger');
            $this->redirigir('admin', 'pedidos');
        }
        $this->vista('admin/pedido_ver', [
            'pedido' => $pedido,
            'detalles' => (new Pedido())->detalles((int) $pedido['id']),
            'titulo' => 'Pedido #' . $pedido['id'],
        ]);
    }

    public function cambiarEstado(): void
    {
        $this->requiereAdmin();
        if (!$this->esPost() || !$this->validarCsrf()) {
            flash('Token de seguridad inválido o petición incorrecta.', 'danger');
            $this->redirigir('admin', 'pedidos');
        }
        $id = (int) filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $estado = trim((string) ($_POST['estado'] ?? ''));
        if ($id > 0 && (new Pedido())->cambiarEstado($id, $estado)) {
            flash('Estado del pedido actualizado correctamente.', 'success');
        } else {
            flash('Estado no válido.', 'danger');
        }
        // Volvemos al detalle para ver el mensaje y el estado ya guardado.
        $this->redirigir('admin', 'verPedido', ['id' => $id]);
    }
}
