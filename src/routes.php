<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Views\PhpRenderer;

return static function (App $app): void {
    $app->get('/', function (Request $request, Response $response) use ($app): Response {
        /** @var PhpRenderer $renderer */
        $renderer = $app->getContainer()->get(PhpRenderer::class);

        return $renderer->render($response, 'index.php', [
            'title' => 'Анализатор страниц',
        ]);
    })->setName('home');
};
