<?php
class Controller
{

    function render(string $view, array $datos = [])
    {
        extract($datos);
        $vista = $view;
        require BASE_PATH . '/vista/layouts/main.php';
    }
}
