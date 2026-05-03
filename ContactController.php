<?php

class ContactController extends Controller
{
    public function index(?string $success = null, ?string $error = null): void
    {
        $this->render('contact/index', [
            'success' => $success,
            'error' => $error,
        ]);
    }

    public function send(): void
    {
        $this->requirePost();
        $this->requireCsrf();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        if (mb_strlen($name) < 2) {
            $this->index(null, 'Nom invalide.');
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->index(null, 'Email invalide.');
            return;
        }
        if (mb_strlen($subject) < 3 || mb_strlen($message) < 10) {
            $this->index(null, 'Merci de renseigner un sujet et un message valides.');
            return;
        }

        // Demo mode: no real email sending.
        $this->index('Votre message a bien ete envoye. Nous vous repondrons rapidement.', null);
    }
}

