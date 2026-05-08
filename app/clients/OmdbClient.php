<?php

class OmdbClient
{
    private string $apikey;

    public function __construct(string $apikey)
    {
        $this->apikey = $apikey;
    }

    public function search(string $query): array
    {
        $url = 'https://www.omdbapi.com/?s=' . urlencode($query)
            . '&apikey=' . $this->apikey
            . '&type=movie&page=1';

        $result = file_get_contents($url);

        if ($result === false) {
            $error = $data['Error'] ?? 'Unknown error';
            throw new ExternalApiException($error);
        }

        $data = json_decode($result, true);

        if (($data['Response'] ?? 'False') === 'False') {
            throw new ExternalApiException('OMDb response is incorrect');
        }

        return $data;
    }
}
