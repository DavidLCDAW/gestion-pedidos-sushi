<?php
require_once BASE_PATH . "/modelo/BddUser.php";

/**
 * Controlador de autenticación y control de acceso
 */
class AuthController
{
    /**
     * Comprueba si hay un usuario guardado en la sesión
     *
     * @return bool true si existe un usuario logueado
     */
    private static function is_logged()
    {
        return isset($_SESSION["user"]);
    }

    /**
     * Procesa el formulario de login del header,
     * guarda el usuario en sesión y devuelve un error
     * si las credenciales no son válidas
     *
     * @return string|null Mensaje de error o null si el login es correcto
     */
    public static function handleLogin(): ?string
    {
        $error = null;
        if (!self::is_logged() && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
            $name = trim($_POST["name"] ?? "");
            $password = $_POST["password"] ?? "";
            if (!empty($name) && !empty($password)) {
                $users = BddUser::getUsers();
                foreach ($users as $user) {
                    if ($user->name === $name && $user->password === $password) {
                        $_SESSION["user"] = ["id" => $user->id, "name" => $user->name, "password" => $user->password, "rol" => $user->rol];
                    }
                }
                if (!self::is_logged()) {
                    $error = "Campos incorrectos";
                }
            } else {
                $error = "Campos vacíos";
            }
        }
        return $error;
    }

    /**
     * Procesa el registro de un usuario nuevo cuando no hay sesión
     * y devuelve un error si los campos están vacíos
     * o el nombre ya existe
     *
     * @return string|null Mensaje de error o null si el registro es correcto
     */
    public static function handleRegister(): ?string
    {
        $error = null;
        if (!self::is_logged() && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
            $name = trim($_POST["name"] ?? "");
            $password = $_POST["password"] ?? "";
            if (!empty($name) && !empty($password)) {
                $error = BddUser::addUser($name, $password);
            } else {
                $error = "Campos vacíos";
            }
        }
        return $error;
    }

    /**
     * Actualiza los datos del usuario logueado
     * y refresca el nombre y la contraseña en la sesión
     *
     * @return string|null Mensaje de error o null si la actualización es correcta
     */
    public static function handleUpdate(): ?string
    {
        $error = null;
        if (self::is_logged() && $_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
            $name = trim($_POST["name"] ?? "");
            $password = $_POST["password"] ?? "";
            if (!empty($name) && !empty($password)) {
                $error = BddUser::updateUser($_SESSION["user"]["id"], $name, $password);
                if ($error === null) {
                    $_SESSION["user"]["name"] = $name;
                    $_SESSION["user"]["password"] = $password;
                }
            } else {
                $error = "Campos vacíos";
            }
        }
        return $error;
    }

    /**
     * Redirige a index.php si no hay un usuario logueado
     *
     * @return void
     */
    public static function require_login()
    {
        if (!self::is_logged()) {
            header("Location: index.php");
            exit();
        }
    }

    /**
     * Comprueba si el usuario de la sesión tiene el rol administrador
     *
     * @return bool true si el usuario es administrador
     */
    public static function is_admin(): bool
    {
        return ($_SESSION["user"]["rol"] ?? null) === "administrador";
    }

    /**
     * Exige que haya un usuario logueado con rol administrador;
     * si no se cumple, redirige a index.php
     *
     * @return void
     */
    public static function require_admin()
    {
        self::require_login();

        if (!self::is_admin()) {
            header("Location: index.php");
            exit();
        }
    }
}
