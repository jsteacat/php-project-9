<?php

declare(strict_types=1);

use App\Database;
use App\UrlRepository;
use DI\ContainerBuilder;
use GuzzleHttp\Client;
use Psr\Container\ContainerInterface;
use Slim\Factory\AppFactory;
use Slim\Flash\Messages;
use Slim\Interfaces\RouteParserInterface;
use Slim\Views\PhpRenderer;

$root = dirname(__DIR__);

if (is_file($root . '/.env')) {
    Dotenv\Dotenv::createUnsafeImmutable($root)->safeLoad();
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$builder = new ContainerBuilder();
$builder->addDefinitions([
    Messages::class => static fn (): Messages => new Messages($_SESSION),
    Client::class => static fn (): Client => new Client([
        'timeout' => 10,
        'connect_timeout' => 5,
    ]),
    PDO::class => static fn (): PDO => Database::connect(),
    UrlRepository::class => static fn (ContainerInterface $container): UrlRepository => new UrlRepository(
        $container->get(PDO::class)
    ),
    PhpRenderer::class => static fn (ContainerInterface $container): PhpRenderer => new PhpRenderer(
        $root . '/templates/',
        ['flash' => $container->get(Messages::class)],
        'layout.php',
    ),
]);
$container = $builder->build();

AppFactory::setContainer($container);
$app = AppFactory::create();

$container->set(
    RouteParserInterface::class,
    static fn (): RouteParserInterface => $app->getRouteCollector()->getRouteParser()
);

$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(
    filter_var(getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
    true,
    true,
);

$routes = require $root . '/src/routes.php';
$routes($app);

return $app;
