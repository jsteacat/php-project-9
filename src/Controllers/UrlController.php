<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Flash;
use App\HttpStatus;
use App\RouteName;
use App\UrlRepository;
use App\UrlValidator;
use PDOException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Flash\Messages;
use Slim\Interfaces\RouteParserInterface;
use Slim\Views\PhpRenderer;
use Throwable;

final class UrlController
{
    private const string INDEX_TEMPLATE = 'urls/index.php';
    private const string SHOW_TEMPLATE = 'urls/show.php';
    private const string FORM_TEMPLATE = 'index.php';
    private const string FORM_TITLE = 'Анализатор страниц';
    private const string INDEX_TITLE = 'Сайты';
    private const string SHOW_TITLE_PREFIX = 'Сайт: ';
    private const string LOCATION_HEADER = 'Location';
    private const string UNIQUE_VIOLATION = '23505';

    public function __construct(
        private readonly PhpRenderer $renderer,
        private readonly UrlRepository $urls,
        private readonly UrlValidator $validator,
        private readonly Messages $flash,
        private readonly RouteParserInterface $routeParser,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return $this->renderer->render($response, self::INDEX_TEMPLATE, [
            'title' => self::INDEX_TITLE,
            'urls' => $this->urls->all(),
        ]);
    }

    /**
     * @throws Throwable
     */
    public function store(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $raw = (string) ($request->getParsedBody()['url'] ?? '');
        $result = $this->validator->validate($raw);

        if ($result->error !== null) {
            return $this->renderer->render(
                $response->withStatus(HttpStatus::UNPROCESSABLE_ENTITY),
                self::FORM_TEMPLATE,
                [
                    'title' => self::FORM_TITLE,
                    'errors' => [$result->error],
                    'value' => $raw,
                ]
            );
        }

        $normalized = $result->normalized ?? '';

        $id = $this->urls->findIdByName($normalized);
        $message = [Flash::ERROR, Flash::URL_EXISTS];

        if ($id === null) {
            try {
                $id = $this->urls->create($normalized);
                $message = [Flash::SUCCESS, Flash::URL_ADDED];
            } catch (PDOException $exception) {
                $id = $exception->getCode() === self::UNIQUE_VIOLATION
                    ? $this->urls->findIdByName($normalized)
                    : null;

                if ($id === null) {
                    throw $exception;
                }
            }
        }

        $this->flash->addMessage(...$message);

        return $this->redirect(
            $response,
            $this->routeParser->urlFor(RouteName::URLS_SHOW, ['id' => $id])
        );
    }

    /**
     * @throws Throwable
     */
    public function show(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $url = $this->findUrl($request, $args);

        return $this->renderer->render($response, self::SHOW_TEMPLATE, [
            'title' => self::SHOW_TITLE_PREFIX . $url['name'],
            'url' => $url,
            'checks' => $this->urls->checks((int) $url['id']),
        ]);
    }

    /**
     * @param array<string, string> $args
     * @return array{id:int, name:string, created_at:string}
     */
    private function findUrl(ServerRequestInterface $request, array $args): array
    {
        $id = $args['id'] ?? '';

        if (! ctype_digit($id)) {
            throw new HttpNotFoundException($request);
        }

        $url = $this->urls->find((int) $id);

        if ($url === null) {
            throw new HttpNotFoundException($request);
        }

        return $url;
    }

    private function redirect(ResponseInterface $response, string $location): ResponseInterface
    {
        return $response
            ->withStatus(HttpStatus::FOUND)
            ->withHeader(self::LOCATION_HEADER, $location);
    }
}
