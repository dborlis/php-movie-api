<?php

$env = parse_ini_file('../.env');

foreach ($env as $key => $value) {
    putenv("$key=$value");
}

require_once '../app/classes/Request.php';
require_once '../app/classes/Response.php';
require_once '../app/classes/Router.php';
require_once '../app/classes/Container.php';
require_once '../app/classes/Cache.php';
require_once '../app/controllers/MovieController.php';
require_once '../app/services/MovieService.php';
require_once '../app/clients/OmdbClient.php';
require_once '../app/DTO/MovieDTO.php';
require_once '../app/exceptions/ExternalApiException.php';

$container = new Container();

$container->set(Router::class, function (Container $c) {
    return new Router();
});

$container->set(Cache::class, function (Container $c) {
    return new Cache();
});

$container->set(OmdbClient::class, function (Container $c) {
    return new OmdbClient(getenv('OMDB_API_KEY') ?: '');
});

$container->set(MovieService::class, function (Container $c) {
    return new MovieService($c->get(OmdbClient::class), $c->get(Cache::class));
});

$container->set(
    MovieController::class,
    function (Container $c) {
        return new MovieController($c->get(MovieService::class));
    }
);
$controller = $container->get(MovieController::class);

$router = $container->get(Router::class);

$router->get('/ping', [$controller, 'ping']);

$router->get('/movies', [$controller, 'list']);

$request = Request::fromGlobals();

try {
    $response = $router->dispatch($request);
} catch (ExternalApiException $e) {
    error_log($e->getMessage());
    $response = Response::fromArray(['error' => 'External service error'], 502);
} catch (Throwable $e) {
    error_log($e->getMessage());
    $response = Response::fromArray(['error' => 'Internal error'], 500);
}

$response->send();
