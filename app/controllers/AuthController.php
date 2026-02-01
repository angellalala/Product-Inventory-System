<?php

class AuthController {
    private $userModel;
    private $view;

    public function __construct($userModel, $view) {
        $this->userModel = $userModel;
        $this->view = $view;
    }

    public function loginForm() {
        return $this->view->make('auth.login')->render();
    }

    public function registerForm() {
        return $this->view->make('auth.register')->render();
    }

    public function register($data) {
        if(!hash_equals($_SESSION['csrf'], $data['csrf'] ?? '')){
             die('Invalid CSRF token');
        }

        $username = ValidationHelper::validateName($data['username']);
        $password = $data['password'];

        
        // Basic validation
        if (empty($username) || empty($password)) {
             return $this->view->make('auth.register', ['error' => 'All fields required'])->render();
        }

        if ($this->userModel->findByUsername($username)) {
             return $this->view->make('auth.register', ['error' => 'Username already taken'])->render();
        }

        if ($this->userModel->create($username, $password)) {
            header('Location: index.php?page=login');
            exit;
        } else {
             return $this->view->make('auth.register', ['error' => 'Registration failed'])->render();
        }
    }

    public function login($data) {
        if(!hash_equals($_SESSION['csrf'], $data['csrf'] ?? '')){
             die('Invalid CSRF token');
        }

        $username = ValidationHelper::validateName($data['username']);
        $password = $data['password'];

        $user = $this->userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php?page=index');
            exit;
        } else {
             return $this->view->make('auth.login', ['error' => 'Invalid credentials'])->render();
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}
