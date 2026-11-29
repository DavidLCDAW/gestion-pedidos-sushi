<?php
class User
{
    private int $id;
    private string $name;
    private string $password;

    function __construct(int $id, string $name, string $password)
    {
        $this->id = $id;
        $this->name = $name;
        $this->password = $password;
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
