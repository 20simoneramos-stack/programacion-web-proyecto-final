<?php
/**
 * Catálogo público: portada con carrusel y página de una categoría.
 * No requiere sesión: cualquier visitante puede ver los productos.
 */
class ProductoController extends Controller
{
    /** Portada: carrusel + todos los productos. */
    public function listar(): void
    {
        $productoModelo = new Producto();
        $this->vista('catalogo/listar', [
            'productos' => $productoModelo->todos(),
            'destacados' => $productoModelo->destacados(3),
            'categorias' => (new Categoria())->todos(),
            'categoria' => null,
            'titulo' => 'Inicio',
        ]);
    }

    /** Catálogo filtrado por categoría (?cat=Playeras, Hoodies, Sudaderas...). */
    public function categoria(): void
    {
        $nombre = trim(strip_tags($_GET['cat'] ?? ''));
        $categoria = $nombre !== '' ? (new Categoria())->porNombre($nombre) : null;

        if (!$categoria) {
            flash('Esa categoría no existe.', 'warning');
            $this->redirigir('producto', 'listar');
        }

        $this->vista('catalogo/listar', [
            'productos' => (new Producto())->todos((int) $categoria['id']),
            'destacados' => [],
            'categorias' => (new Categoria())->todos(),
            'categoria' => $categoria,
            'titulo' => $categoria['nombre'],
        ]);
    }
}
