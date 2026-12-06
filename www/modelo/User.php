<?php
/**
 * Entidad que representa a un usuario de la aplicación
 */
class User
{
    private int $id;
    private string $name;
    private string $password;
    private string $rol;

    /**
     * Crea un usuario con id, nombre, contraseña y rol
     *
     * @param int $id Identificador del usuario
     * @param string $name Nombre de usuario
     * @param string $password Contraseña del usuario
     * @param string $rol Rol del usuario
     */
    function __construct(int $id, string $name, string $password, string $rol)
    {
        $this->id = $id;
        $this->name = $name;
        $this->password = $password;
        $this->rol = $rol;
    }

    /**
     * Permite leer las propiedades privadas del usuario
     *
     * @param string $name Nombre de la propiedad
     * @return mixed Valor de la propiedad solicitada
     */
    public function __get(string $name)
    {
        return $this->$name;
    }

    /**
     * Permite modificar las propiedades privadas del usuario
     *
     * @param string $name Nombre de la propiedad
     * @param string $value Nuevo valor de la propiedad
     * @return void
     */
    public function __set(string $name, string $value)
    {
        $this->$name = $value;
    }
}
