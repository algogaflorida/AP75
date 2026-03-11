<?php
class UsuarioController{
    private $gestor;

    public function __construct($gestor){
        $this->gestor = $gestor;
    }

    public function registro(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $nuevoUsuario = new Usuario($email, $passwordHash);

            $this->gestor->registrarUsuario($nuevoUsuario);

            header('Location: index.php?accion=registro');
            exit;
        }
        include "views/registro.php";
    }

    public function login(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $email = $_POST['email'];
            $password = $_POST['password'];

            $usuario = $this->gestor->buscarUsuarioPorEmail($email);

            if ($usuario && password_verify($password, $usuario->getPassword())) {

                $_SESSION['usuarioId'] = $usuario->getId();
                $_SESSION['usuarioEmail'] = $usuario->getEmail();

                header('Location: index.php');
                exit;
            } else {
                $error = 'Credenciales incorrectas';
            }
        }
        include "views/login.php";
    }

    public function logout(){
        $_SESSION=[];

        session_destroy();

        header('Location: index.php?accion=login');
        exit;
    }
}