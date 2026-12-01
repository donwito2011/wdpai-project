<?php

declare(strict_types=1);

namespace App\Controller;

final class SecurityController extends AppController
{
    public function login(): void
    {
        $login = '';
        $errors = [];

        if ($this->isPost()) {
            $login = trim((string) ($_POST['login'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');

            $errors = $this->validateLogin($login, $password);

            if ($errors === []) {
                // No database yet: credentials are not checked, a valid form just continues to the app.
                $this->redirect('/characters');
            }

            http_response_code(422);
        }

        $this->render('auth/login', [
            'pageTitle' => 'Log In',
            'login' => $login,
            'errors' => $errors,
        ], 'blank');
    }

    /**
     * @return array<string, string> field name => error message
     */
    private function validateLogin(string $login, string $password): array
    {
        $errors = [];

        if ($login === '') {
            $errors['login'] = 'Enter your username or email.';
        } elseif (str_contains($login, '@') && filter_var($login, FILTER_VALIDATE_EMAIL) === false) {
            $errors['login'] = 'Enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }

        return $errors;
    }
}
