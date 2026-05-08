<?php

// TODO
// Можно разделить cache interface
// -CacheInterface
// -FileCache
// -RedisCache

class Cache
{
    private string $cacheFolder = '../cache/';

    public function __construct()
    {
        if (!is_dir($this->cacheFolder)) {
            mkdir($this->cacheFolder, 0777, true);
        }
    }

    public function has(string $identifier, int $ttl = 3600): bool
    {
        $file = $this->getFileName($identifier);

        if (!file_exists($file)) {
            return false;
        }

        return (time() - filemtime($file)) < $ttl;
    }

    public function get(string $identifier): array
    {
        $data = file_get_contents($this->getFileName($identifier));

        if ($data === false) {
            return [];
        }

        return json_decode($data, true);
    }

    public function set(string $identifier, array $data): void
    {
        file_put_contents($this->getFileName($identifier), json_encode($data));
    }

    private function getFileName(string $identifier): string
    {
        return $this->cacheFolder . md5($identifier);
    }
}
