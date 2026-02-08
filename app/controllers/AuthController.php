<?php

namespace app\controllers;

use app\models\User;

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
        require_once '../app/views/auth/login.php';
    }

    public function register()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
        require_once '../app/views/auth/register.php';
    }

    public function handleRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nom' => $_POST['nom'] ?? '',
                'prenom' => $_POST['prenom'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
            ];

                        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || empty($data['password'])) {
                $error = "Tous les champs sont obligatoires.";
                require_once '../app/views/auth/register.php';
                return;
            }

            if ($this->userModel->exists($data['email'])) {
                $error = "Cet email est déjà utilisé.";
                require_once '../app/views/auth/register.php';
                return;
            }

            if ($this->userModel->register($data)) {
                header('Location: index.php?controller=auth&action=login&registered=1');
                exit;
            } else {
                $error = "Une erreur est survenue lors de l'inscription.";
                require_once '../app/views/auth/register.php';
            }
        }
    }

    public function handleLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = "Tous les champs sont obligatoires.";
                require_once '../app/views/auth/login.php';
                return;
            }

            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_prenom'] = $user['prenom'];
                header('Location: index.php');
                exit;
            } else {
                $error = "Email ou mot de passe incorrect.";
                require_once '../app/views/auth/login.php';
            }
        }
    }

    public function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
