<?php

declare(strict_types=1);

use App\PageParser;
use App\UrlRepository;
use App\UrlValidator;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use Slim\Exception\HttpNotFoundException;
use Slim\Flash\Messages;
use Slim\Views\PhpRenderer;

return static function (App $app): void {
    $app->get('/', function (Request $request, Response $response) use ($app): Response {
        /** @var PhpRenderer $renderer */
        $renderer = $app->getContainer()->get(PhpRenderer::class);

        return $renderer->render($response, 'index.php', [
            'title' => 'Анализатор страниц',
            'errors' => [],
            'value' => '',
        ]);
    })->setName('home');

    $app->post('/urls', function (Request $request, Response $response) use ($app): Response {
        /** @var PhpRenderer $renderer */
        $renderer = $app->getContainer()->get(PhpRenderer::class);
        /** @var UrlValidator $validator */
        $validator = $app->getContainer()->get(UrlValidator::class);
        /** @var UrlRepository $urls */
        $urls = $app->getContainer()->get(UrlRepository::class);

        $raw = (string) ($request->getParsedBody()['url'] ?? '');
        $result = $validator->validate($raw);

        if ($result['error'] !== null) {
            return $renderer->render($response->withStatus(200), 'index.php', [
                'title' => 'Анализатор страниц',
                'errors' => [$result['error']],
                'value' => $raw,
            ]);
        }

        $normalized = $result['normalized'] ?? '';

        if ($urls->exists($normalized)) {
            $app->getContainer()->get(Messages::class)->addMessage('error', 'Страница уже существует');

            $url = $app->getRouteCollector()->getRouteParser()->urlFor('home');

            return $response->withStatus(302)->withHeader('Location', $url);
        }

        try {
            $id = $urls->create($normalized);
        } catch (\PDOException $exception) {
            if ($exception->getCode() !== '23505') {
                throw $exception;
            }

            $app->getContainer()->get(Messages::class)->addMessage('error', 'Страница уже существует');

            $url = $app->getRouteCollector()->getRouteParser()->urlFor('home');

            return $response->withStatus(302)->withHeader('Location', $url);
        }

        $app->getContainer()->get(Messages::class)->addMessage('success', 'Страница успешно добавлена');

        $url = $app->getRouteCollector()->getRouteParser()->urlFor('urls.show', ['id' => $id]);

        return $response->withStatus(302)->withHeader('Location', $url);
    })->setName('urls.create');

    $app->get('/urls', function (Request $request, Response $response) use ($app): Response {
        /** @var PhpRenderer $renderer */
        $renderer = $app->getContainer()->get(PhpRenderer::class);
        /** @var UrlRepository $urls */
        $urls = $app->getContainer()->get(UrlRepository::class);

        return $renderer->render($response, 'urls/index.php', [
            'title' => 'Сайты',
            'urls' => $urls->all(),
        ]);
    })->setName('urls.index');

    $app->get('/urls/{id}', function (Request $request, Response $response, array $args) use ($app): Response {
        /** @var PhpRenderer $renderer */
        $renderer = $app->getContainer()->get(PhpRenderer::class);
        /** @var UrlRepository $urls */
        $urls = $app->getContainer()->get(UrlRepository::class);

        $id = $args['id'] ?? '';

        if (! ctype_digit((string) $id)) {
            throw new HttpNotFoundException($request);
        }

        $url = $urls->find((int) $id);

        if ($url === null) {
            throw new HttpNotFoundException($request);
        }

        return $renderer->render($response, 'urls/show.php', [
            'title' => 'Сайт: ' . $url['name'],
            'url' => $url,
            'checks' => $urls->checks((int) $url['id']),
        ]);
    })->setName('urls.show');

    $app->post('/urls/{id}/checks', function (Request $request, Response $response, array $args) use ($app): Response {
        /** @var UrlRepository $urls */
        $urls = $app->getContainer()->get(UrlRepository::class);

        $id = $args['id'] ?? '';

        if (! ctype_digit((string) $id)) {
            throw new HttpNotFoundException($request);
        }

        $url = $urls->find((int) $id);

        if ($url === null) {
            throw new HttpNotFoundException($request);
        }

        /** @var Client $client */
        $client = $app->getContainer()->get(Client::class);
        /** @var Messages $flash */
        $flash = $app->getContainer()->get(Messages::class);
        $location = $app->getRouteCollector()->getRouteParser()->urlFor('urls.show', ['id' => $url['id']]);

        try {
            $page = $client->request('GET', $url['name']);
        } catch (GuzzleException) {
            $flash->addMessage('error', 'Произошла ошибка при проверке, не удалось подключиться');

            return $response->withStatus(302)->withHeader('Location', $location);
        }

        /** @var PageParser $parser */
        $parser = $app->getContainer()->get(PageParser::class);
        $parsed = $parser->parse((string) $page->getBody());

        $urls->createCheck(
            (int) $url['id'],
            $page->getStatusCode(),
            $parsed['h1'],
            $parsed['title'],
            $parsed['description'],
        );
        $flash->addMessage('success', 'Страница успешно проверена');

        return $response->withStatus(302)->withHeader('Location', $location);
    })->setName('urls.checks.create');
};
