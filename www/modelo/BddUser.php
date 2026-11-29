<?php
require_once BASE_PATH . "/modelo/User.php";

class BddUser
{

    public static function getUsers(): array
    {
        $json = file_get_contents(BASE_PATH . "/files/users.json");
        $datos = json_decode($json, true) ?? [];
        $users = [];
        foreach ($datos as $dato) {
            $users[] = new User($dato["name"], $dato["password"]);
        }
        return $users;
    }

    public static function addUser(string $name, string $password)
    {
        foreach (self::getUsers() as $u) {
            if ($u->name === $name) {
                return "Ese usuario ya existe";
            }
        }

        $user = new User($name, $password);

        $ruta  = BASE_PATH . "/files/users.json";
        $datos = json_decode(file_get_contents($ruta), true) ?? [];

        $datos[] = ["name" => $user->name, "password" => $user->password,];

        file_put_contents($ruta, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
        return null;
    }
}
