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
}
