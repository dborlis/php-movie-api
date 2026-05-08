<?php

class MovieService
{
    private OmdbClient $client;
    private Cache $cache;

    public function __construct(OmdbClient $client, Cache $cache)
    {
        $this->client = $client;
        $this->cache = $cache;
    }
    public function getMovies(string $query): array
    {

        if ($this->cache->has($query, 600)) {
            $data = $this->cache->get($query);
        } else {
            $data = $this->client->search($query)['Search'] ?? [];
            $this->cache->set($query, $data);
        }

        return array_map(
            fn($item) => new MovieDTO($item),
            $data
        );
    }
}
