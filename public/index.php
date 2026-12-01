<?php

declare(strict_types=1);

use App\Controller\CharacterController;
use App\Controller\DefaultController;
use App\Controller\SecurityController;
use App\Controller\SettingsController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$routing = new Routing();

$routing->get('/characters', CharacterController::class, 'index');
$routing->get('/characters/create', CharacterController::class, 'create');
$routing->get('/characters/{id}', CharacterController::class, 'show');
$routing->get('/settings', SettingsController::class, 'index');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->get('/logout', SecurityController::class, 'logout');
$routing->get('/', DefaultController::class, 'index');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    (new DefaultController())->notFound();
}
