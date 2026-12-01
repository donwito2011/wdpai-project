<?php

declare(strict_types=1);

namespace App\Controller;

final class SecurityController extends AppController
{
    private const PASSWORD_MIN_LENGTH = 8;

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

    public function logout(): void
    {
        // No session yet: nothing to clear. At the authentication stage this destroys the session first.
        $this->redirect('/login');
    }

    public function register(): void
    {
        $username = '';
        $email = '';
        $errors = [];

        if ($this->isPost()) {
            $username = trim((string) ($_POST['username'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

            $errors = $this->validateRegistration($username, $email, $password, $passwordConfirmation);

            if ($errors === []) {
                // No database yet: the account is not saved, a valid form just continues to the login page.
                $this->redirect('/login');
            }

            http_response_code(422);
        }

        $this->render('auth/register', [
            'pageTitle' => 'Create Account',
            'username' => $username,
            'email' => $email,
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
        } elseif (str_contains($login, '@') && !$this->isValidEmail($login)) {
            $errors['login'] = 'Enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }

        return $errors;
    }

    /**
     * @return array<string, string> field name => error message
     */
    private function validateRegistration(
        string $username,
        string $email,
        string $password,
        string $passwordConfirmation,
    ): array {
        $errors = [];

        if ($username === '') {
            $errors['username'] = 'Choose a username.';
        } elseif (preg_match('/^[A-Za-z0-9_-]{3,30}$/', $username) !== 1) {
            $errors['username'] = 'Use 3–30 letters, digits, "_" or "-".';
        }

        if ($email === '') {
            $errors['email'] = 'Enter your email.';
        } elseif (!$this->isValidEmail($email)) {
            $errors['email'] = 'Enter a valid email address.';
        }

        if ($password === '') {
            $errors['password'] = 'Choose a password.';
        } elseif (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            $errors['password'] = 'Use at least ' . self::PASSWORD_MIN_LENGTH . ' characters.';
        }

        if ($passwordConfirmation === '') {
            $errors['password_confirmation'] = 'Repeat your password.';
        } elseif ($password !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Passwords do not match.';
        }

        return $errors;
    }

    private function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
