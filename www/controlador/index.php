<?php
/**
 * Controlador genérico encargado de renderizar las vistas
 */
class Controller
{
    /**
     * Renderiza una vista dentro del layout principal
     * pasando los datos como variables disponibles
     *
     * @param string $view Nombre de la carpeta de la vista
     * @param array $datos Datos que se pasan a la vista
     * @return void
     */
    function render(string $view, array $datos = [])
    {
        extract($datos);
        $vista = $view;
        require BASE_PATH . '/vista/layouts/main.php';
    }
}
