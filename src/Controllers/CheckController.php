<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Flash;
use App\HttpStatus;
use App\PageParser;
use App\RouteName;
use App\UrlRepository;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;
use Slim\Flash\Messages;
use Slim\Interfaces\RouteParserInterface;

final class CheckController
{
    private const string LOCATION_HEADER = 'Location';
    private const string HTTP_METHOD_GET = 'GET';

    public function __construct(
        private readonly UrlRepository $urls,
        private readonly Client $client,
        private readonly PageParser $parser,
        private readonly Messages $flash,
        private readonly RouteParserInterface $routeParser,
    ) {
    }

    public function store(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $url = $this->findUrl($request, $args);
        $location = $this->routeParser->urlFor(RouteName::URLS_SHOW, ['id' => $url['id']]);

        try {
            $page = $this->client->request(self::HTTP_METHOD_GET, $url['name']);
        } catch (GuzzleException) {
            $this->flash->addMessage(Flash::ERROR, Flash::CHECK_FAILED);

            return $this->redirect($response, $location);
        }

        $parsed = $this->parser->parse((string) $page->getBody());

        $this->urls->createCheck(
            (int) $url['id'],
            $page->getStatusCode(),
            $parsed['h1'],
            $parsed['title'],
            $parsed['description'],
        );

        $this->flash->addMessage(Flash::SUCCESS, Flash::CHECK_SUCCESS);

        return $this->redirect($response, $location);
    }

    /**
     * @param array<string, string> $args
     * @return array{id:int, name:string, created_at:string}
     */
    private function findUrl(ServerRequestInterface $request, array $args): array
    {
        $id = $args['id'] ?? '';

        if (! ctype_digit((string) $id)) {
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
