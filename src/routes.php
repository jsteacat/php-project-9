<?php

declare(strict_types=1);

use App\Controllers\CheckController;
use App\Controllers\HomeController;
use App\Controllers\UrlController;
use App\RouteName;
use Slim\App;

return static function (App $app): void {
    $app->get('/', HomeController::class)->setName(RouteName::HOME);
    $app->post('/urls', [UrlController::class, 'store'])->setName(RouteName::URLS_CREATE);
    $app->get('/urls', [UrlController::class, 'index'])->setName(RouteName::URLS_INDEX);
    $app->get('/urls/{id}', [UrlController::class, 'show'])->setName(RouteName::URLS_SHOW);
    $app->post('/urls/{id}/checks', [CheckController::class, 'store'])->setName(RouteName::URLS_CHECKS_CREATE);
};
