<?php

declare(strict_types=1);

namespace App\Controller;

final class DefaultController extends AppController
{
    public function index(): void
    {
        $this->render('home/index', [
            'pageTitle' => 'Moja aplikacja',
        ], null);
    }

    public function notFound(): void
    {
        $this->render('errors/not-found', [
            'pageTitle' => 'Page not found',
        ], 'blank');
    }
}
