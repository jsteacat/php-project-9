<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Views\PhpRenderer;
use Throwable;

final class HomeController
{
    private const string TEMPLATE = 'index.php';
    private const string TITLE = 'Анализатор страниц';

    public function __construct(private readonly PhpRenderer $renderer)
    {
    }

    /**
     * @throws Throwable
     */
    public function __invoke(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->renderer->render($response, self::TEMPLATE, [
            'title' => self::TITLE,
            'errors' => [],
            'value' => '',
        ]);
    }
}
