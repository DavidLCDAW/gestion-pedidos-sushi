<?php
require_once BASE_PATH . "/modelo/User.php";

class BddUser
{
    private static function ruta(): string
    {
        return BASE_PATH . "/files/users.json";
    }

    private static function leer(): array
    {
        return json_decode(file_get_contents(self::ruta()), true) ?? [];
    }

    private static function escribir(array $datos): void
    {
        file_put_contents(
            self::ruta(),
            json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    private static function siguienteId(array $datos): int
    {
        $max = 0;
        foreach ($datos as $dato) {
            $max = max($max, (int)($dato["id"] ?? 0));
        }
        return $max + 1;
    }

    public static function getUsers(): array
    {
        $users = [];
        foreach (self::leer() as $dato) {
            $users[] = new User((int)$dato["id"], $dato["name"], $dato["password"], $dato["rol"] ?? "cliente");
        }
        return $users;
    }

    public static function addUser(string $name, string $password, string $rol = "cliente"): ?string
    {
        foreach (self::getUsers() as $u) {
            if ($u->name === $name) {
                return "Ese usuario ya existe";
            }
        }

        $datos = self::leer();
        $user  = new User(self::siguienteId($datos), $name, $password, $rol);

        $datos[] = [
            "id" => $user->id,
            "name" => $user->name,
            "password" => $user->password,
            "rol" => $user->rol
        ];

        self::escribir($datos);
        return null;
    }

    public static function updateUser(int $id, string $name, string $password): ?string
    {
        $datos = self::leer();

        foreach ($datos as $dato) {
            if ((int)$dato["id"] !== $id && $dato["name"] === $name) {
                return "Ese usuario ya existe";
            }
        }

        $encontrado = false;
        foreach ($datos as $i => $dato) {
            if ((int)$dato["id"] === $id) {
                $datos[$i] = [
                    "id" => $id,
                    "name" => $name,
                    "password" => $password,
                    "rol" => $dato["rol"] ?? "cliente",
                ];
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            return "Usuario no encontrado";
        }

        self::escribir($datos);
        return null;
    }
}
