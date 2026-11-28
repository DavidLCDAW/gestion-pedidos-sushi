<?php
class User
{
    private string $name;
    private string $password;

    function __construct(string $name, string $password)
    {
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
