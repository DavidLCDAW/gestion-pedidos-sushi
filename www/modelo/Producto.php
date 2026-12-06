<?php
/**
 * Entidad que representa un producto de la carta
 */
class Producto
{
    private int $id;
    private string $category;
    private string $name;
    private float $price;
    private string $image;
    private string $alergenos;


    /**
     * Crea un producto con todos sus datos
     *
     * @param int $id Identificador del producto
     * @param string $category Categoría del producto
     * @param string $name Nombre del producto
     * @param float $price Precio del producto
     * @param string $image Nombre del fichero de imagen
     * @param string $alergenos Alérgenos separados por comas
     */
    function __construct(int $id, string $category, string $name, float $price, string $image, string $alergenos)
    {
        $this->id = $id;
        $this->category = $category;
        $this->name = $name;
        $this->price = $price;
        $this->image = $image;
        $this->alergenos = $alergenos;
    }

    /**
     * Permite leer las propiedades privadas del producto
     *
     * @param string $name Nombre de la propiedad
     * @return mixed Valor de la propiedad solicitada
     */
    public function __get(string $name)
    {
        return $this->$name;
    }

    /**
     * Permite modificar las propiedades privadas del producto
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
