<?php
/** Páginas informativas del sitio. */
class PaginaController extends Controller
{
    public function nosotros(): void
    {
        $this->vista('pagina/nosotros', ['titulo' => 'Nosotros']);
    }
}
