<?php
/**
 * Modelo de productos. Es una fachada delgada: delega el acceso a datos
 * en ProductoRepository, siguiendo el patrón Repository + MVC.
 */
class Producto
{
    private ProductoRepository $repositorio;

    public function __construct()
    {
        $this->repositorio = new ProductoRepository();
    }

    public function todos(?int $categoriaId = null, ?string $nombreCategoria = null): array
    {
        return $this->repositorio->todos($categoriaId, $nombreCategoria);
    }

    public function destacados(int $limite = 3): array
    {
        return $this->repositorio->destacados($limite);
    }

    public function porId(int $id): ?array
    {
        return $this->repositorio->porId($id);
    }

    public function tallas(int $id): array
    {
        return $this->repositorio->tallas($id);
    }

    public function crear(string $nombre, ?string $descripcion, float $precio, string $imagen, ?int $categoria, ?float $precioAnterior = null): int
    {
        return $this->repositorio->crear($nombre, $descripcion, $precio, $imagen, $categoria, $precioAnterior);
    }

    public function actualizar(int $id, string $nombre, ?string $descripcion, float $precio, string $imagen, ?int $categoria, ?float $precioAnterior = null): bool
    {
        return $this->repositorio->actualizar($id, $nombre, $descripcion, $precio, $imagen, $categoria, $precioAnterior);
    }

    public function guardarTallas(int $id, array $tallas): void
    {
        $this->repositorio->guardarTallas($id, $tallas);
    }

    public function eliminar(int $id): bool
    {
        return $this->repositorio->eliminar($id);
    }

    public function contar(): int
    {
        return $this->repositorio->contar();
    }
}
