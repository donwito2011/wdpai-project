<?php

declare(strict_types=1);

namespace App\Controller;

final class SecurityController extends AppController
{
    public function login(): void
    {
        $this->render('auth/login', [
            'pageTitle' => 'Log In',
        ], 'blank');
    }
}
