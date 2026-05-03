<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = Auth::user();
        $orders = Order::listByUser((int)$user['id']);

        $this->render('dashboard/index', [
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function profileForm(): void
    {
        $user = Auth::user();
        $this->render('dashboard/profile', ['user' => $user]);
    }

    public function profileUpdate(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $user = Auth::user();
        $userId = (int)$user['id'];

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        if ($name === '' || mb_strlen($name) < 2) {
            $this->render('dashboard/profile', ['user' => $user, 'error' => 'Nom invalide.']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->render('dashboard/profile', ['user' => $user, 'error' => 'Email invalide.']);
            return;
        }

        // Check unique email if changed.
        $existing = User::findByEmail($email);
        if ($existing && (int)$existing['id'] !== $userId) {
            $this->render('dashboard/profile', ['user' => $user, 'error' => 'Cet email est déjà utilisé.']);
            return;
        }

        User::updateProfile($userId, $name, $email);
        $this->redirectToRoute('dashboard_profile');
    }
}

