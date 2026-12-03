<?php
require_once BASE_PATH . "/modelo/BddUser.php";

class AuthController
{
    private static function is_logged()
    {
        return isset($_SESSION["user"]);
    }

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

    public static function require_login()
    {
        if (!self::is_logged()) {
            header("Location: index.php");
            exit();
        }
    }

    public static function is_admin(): bool
    {
        return ($_SESSION["user"]["rol"] ?? null) === "administrador";
    }

    public static function require_admin()
    {
        self::require_login();

        if (!self::is_admin()) {
            http_response_code(403);
            exit("Acceso denegado");
        }
    }
}
