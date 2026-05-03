<?php

class AuthController extends Controller
{
    public function loginForm(?string $error = null): void
    {
        $this->render('auth/login', ['error' => $error]);
    }

    public function login(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->loginForm('Email invalide.');
            return;
        }
        if (strlen($password) < 6) {
            $this->loginForm('Mot de passe trop court.');
            return;
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->loginForm('Identifiants incorrects.');
            return;
        }

        Auth::login((int)$user['id']);
        header('Location: index.php?r=home&success=' . urlencode('Connexion reussie.'));
        exit;
    }

    public function registerForm(?string $error = null): void
    {
        $this->render('auth/register', ['error' => $error]);
    }

    public function register(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($name === '' || mb_strlen($name) < 2) {
            $this->registerForm('Nom invalide.');
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->registerForm('Email invalide.');
            return;
        }
        if (strlen($password) < 6) {
            $this->registerForm('Mot de passe doit contenir au moins 6 caractères.');
            return;
        }

        if (User::findByEmail($email)) {
            $this->registerForm('Cet email est déjà utilisé.');
            return;
        }

        $userId = User::create($name, $email, $password);
        Auth::login($userId);
        header('Location: index.php?r=home&success=' . urlencode('Compte cree avec succes.'));
        exit;
    }

    public function logout(): void
    {
        $this->requirePost();
        $this->requireCsrf();
        Auth::logout();
        header('Location: index.php?r=home&success=' . urlencode('Deconnexion reussie.'));
        exit;
    }

    public function logoutPage(): void
    {
        Auth::requireLogin();
        $this->render('auth/logout');
    }
}

