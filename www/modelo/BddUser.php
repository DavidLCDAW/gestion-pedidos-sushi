<?php
require_once BASE_PATH . "/modelo/User.php";

/**
 * Modelo de acceso a los usuarios guardados en users.json
 */
class BddUser
{
    /**
     * Devuelve la ruta absoluta del fichero de usuarios
     *
     * @return string Ruta del fichero users.json
     */
    private static function ruta(): string
    {
        return BASE_PATH . "/files/users.json";
    }

    /**
     * Lee el fichero users.json y devuelve su contenido
     *
     * @return array Lista de usuarios leída del JSON
     */
    private static function leer(): array
    {
        return json_decode(file_get_contents(self::ruta()), true) ?? [];
    }

    /**
     * Guarda el array de usuarios en users.json
     *
     * @param array $datos Usuarios que se van a guardar
     * @return void
     */
    private static function escribir(array $datos): void
    {
        file_put_contents(
            self::ruta(),
            json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    /**
     * Calcula el siguiente id disponible
     *
     * @param array $datos Usuarios existentes
     * @return int Siguiente id libre
     */
    private static function siguienteId(array $datos): int
    {
        $max = 0;
        foreach ($datos as $dato) {
            $max = max($max, (int)($dato["id"] ?? 0));
        }
        return $max + 1;
    }

    /**
     * Devuelve todos los usuarios como objetos User
     *
     * @return User[] Lista de usuarios
     */
    public static function getUsers(): array
    {
        $users = [];
        foreach (self::leer() as $dato) {
            $users[] = new User((int)$dato["id"], $dato["name"], $dato["password"], $dato["rol"] ?? "cliente");
        }
        return $users;
    }

    /**
     * Crea un usuario nuevo con el rol indicado
     *
     * @param string $name Nombre de usuario
     * @param string $password Contraseña del usuario
     * @param string $rol Rol del usuario
     * @return string|null Mensaje de error o null si se creó correctamente
     */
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

    /**
     * Actualiza el nombre y la contraseña de un usuario conservando su rol
     *
     * @param int $id Identificador del usuario
     * @param string $name Nuevo nombre de usuario
     * @param string $password Nueva contraseña
     * @return string|null Mensaje de error o null si se actualizó correctamente
     */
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
