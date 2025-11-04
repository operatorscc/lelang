<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\AuthService;

class AuthController
{
    protected $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function login()
    {
        // Logic for user login
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->authService->authenticate($email, $password);

            if ($user) {
                // Set user session and redirect
                $_SESSION['user_id'] = $user->id;
                header('Location: /home');
                exit;
            } else {
                // Handle login failure
                $error = "Invalid email or password.";
                include '../app/Views/auth/login.php';
            }
        } else {
            include '../app/Views/auth/login.php';
        }
    }

    public function register()
    {
        // Logic for user registration
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->authService->register($name, $email, $password);

            if ($user) {
                // Redirect to login page after successful registration
                header('Location: /auth/login');
                exit;
            } else {
                // Handle registration failure
                $error = "Registration failed. Please try again.";
                include '../app/Views/auth/register.php';
            }
        } else {
            include '../app/Views/auth/register.php';
        }
    }

    public function logout()
    {
        // Logic for user logout
        session_destroy();
        header('Location: /auth/login');
        exit;
    }
}