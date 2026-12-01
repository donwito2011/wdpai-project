<?php

declare(strict_types=1);

namespace App\Controller;

final class SettingsController extends AppController
{
    public function index(): void
    {
        $this->render('settings/index', [
            'pageTitle' => 'Settings',
            'user' => $this->findCurrentUser(),
        ]);
    }

    /**
     * Mock signed-in user until the session/authentication stage.
     *
     * @return array{username: string, email: string}
     */
    private function findCurrentUser(): array
    {
        return [
            'username' => 'DungeonMaster_Dan',
            'email' => 'dan@adventurer.io',
        ];
    }
}
