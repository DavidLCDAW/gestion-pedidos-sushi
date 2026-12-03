<?php
class User
{
    private int $id;
    private string $name;
    private string $password;
    private string $rol;

    function __construct(int $id, string $name, string $password, string $rol)
    {
        $this->id = $id;
        $this->name = $name;
        $this->password = $password;
        $this->rol = $rol;
    }

    public function __get(string $name)
    {
        return $this->$name;
    }
    public function __set(string $name, string $value)
    {
        $this->$name = $value;
    }
}
