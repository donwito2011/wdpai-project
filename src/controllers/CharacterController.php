<?php

declare(strict_types=1);

namespace App\Controller;

final class CharacterController extends AppController
{
    public function index(): void
    {
        $this->render('characters/index', [
            'pageTitle' => 'Folders & Campaigns',
        ]);
    }

    public function create(): void
    {
        $this->render('characters/create', [
            'pageTitle' => 'Hero Builder',
        ]);
    }

    public function show(int $id): void
    {
        $this->render('characters/show', [
            'pageTitle' => 'Character Sheet',
            'characterId' => $id,
            'name' => 'Valeros Thorn',
            'characterClass' => 'Fighter',
            'level' => 5,
        ]);
    }
}
