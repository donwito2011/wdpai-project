<?php

declare(strict_types=1);

namespace App\Controller;

final class DefaultController extends AppController
{
    public function index(): void
    {
        // The app has no separate landing page yet; the character folders are the main screen.
        $this->redirect('/characters');
    }

    public function notFound(): void
    {
        $this->render('errors/not-found', [
            'pageTitle' => 'Page not found',
        ], 'blank');
    }
}
