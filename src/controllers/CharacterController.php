<?php

declare(strict_types=1);

namespace App\Controller;

final class CharacterController extends AppController
{
    public function index(): void
    {
        $this->render('characters', [
            'pageTitle' => 'Folders & Campaigns',
        ]);
    }

    public function show(int $id): void
    {
        $this->render('character', [
            'pageTitle' => 'Character Sheet',
            'characterId' => $id,
            'name' => 'Valeros Thorn',
            'characterClass' => 'Fighter',
            'level' => 5,
        ]);
    }
}
