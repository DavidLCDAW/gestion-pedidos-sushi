<?php

class Producto
{
    private int $id;
    private string $category;
    private string $name;
    private float $price;
    private string $image;
    private string $alergenos;


    function __construct(int $id, string $category, string $name, float $price, string $image, string $alergenos)
    {
        $this->id = $id;
        $this->category = $category;
        $this->name = $name;
        $this->price = $price;
        $this->image = $image;
        $this->alergenos = $alergenos;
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
