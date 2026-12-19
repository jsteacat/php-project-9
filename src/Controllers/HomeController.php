<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Views\PhpRenderer;

final class HomeController
{
    private const TEMPLATE = 'index.php';
    private const TITLE = 'Анализатор страниц';

    public function __construct(private PhpRenderer $renderer)
    {
    }

    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->renderer->render($response, self::TEMPLATE, [
            'title' => self::TITLE,
            'errors' => [],
            'value' => '',
        ]);
    }
}
