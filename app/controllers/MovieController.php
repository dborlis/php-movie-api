<?php

class MovieController
{
    private MovieService $service;

    public function __construct(MovieService $service)
    {
        $this->service = $service;
    }

    public function ping(Request $request): Response
    {
        return Response::fromArray(['message' => 'pong']);
    }

    public function list(Request $request): Response
    {
        $query = $request->getQueryParam('query', 'batman');
        $movies = $this->service->getMovies($query);
        return Response::fromArray(array_map(fn($dto) => $dto->toArray(), $movies));
    }
}
