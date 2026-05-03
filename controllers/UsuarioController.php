<?php
class UsuarioController {

    private $gestor;

    public function __construct($gestor) {
        $this->gestor = $gestor;
    }

    public function alta() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['confirm_password'])) {
                
                $username = $_POST['username'];
                $passwordPlana = $_POST['password'];
                $confirmPassword = $_POST['confirm_password'];

                if ($passwordPlana === $confirmPassword) {
                    $passwordHash = password_hash($passwordPlana, PASSWORD_DEFAULT);
                    $nuevoUsuario = new Usuario($username, $passwordHash);
                    $this->gestor->registrarUsuario($nuevoUsuario);
                    
                    header("Location: index.php?accion=login");
                    exit;
                } else {
                    $error = "Las contraseñas no coinciden.";
                }
            } else {
                $error = "Por favor, complete todos los campos.";
            }
        }

        include "views/alta.php";
    }

    public function login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'];
            $passwordPlana = $_POST['password'];
            $recordar = isset($_POST['recordarme']);

            $usuario = $this->gestor->buscarUsuarioPorUsername($username);
           
            if ($usuario && password_verify($passwordPlana, $usuario->getPassword())) {
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['usuarioUsername'] = $usuario->getUsername();
               
                if ($recordar) {
                    $token = base64_encode($usuario->getUsername()); 
                    setcookie(
                        "usuario_login", 
                        $token, 
                        [
                            'expires' => time() + (86400 * 30), 
                            'path' => '/',
                            'httponly' => true,  
                            'samesite' => 'Strict' 
                        ]
                    );
                }

                if (isset($_POST['tema'])) {
                    setcookie(
                        "tema_preferido", 
                        $_POST['tema'], 
                        time() + (86400 * 30), 
                        "/"
                    );
                    $_COOKIE['tema_preferido'] = $_POST['tema'];
                }

                header("Location: index.php");
                exit;
            } else {
                $error = "Credenciales incorrectas.";
            }
        }
 
        include "views/login.php";
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        
        if (isset($_COOKIE['usuario_login'])) {
            setcookie('usuario_login', '', time() - 3600, '/');
        }

        header("Location: index.php?accion=login");
        exit;
    }
}