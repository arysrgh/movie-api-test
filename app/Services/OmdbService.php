<?php

namespace App\Services;

use GuzzleHttp\Client;

class OmdbService
{
    protected $client;
    protected $apiKey = '41c4b186';

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://www.omdbapi.com/'
        ]);
    }

    public function search($params)
    {
        $params['apikey'] = $this->apiKey;

        $response = $this->client->get('', ['query' => $params]);
        $data = json_decode($response->getBody(), true);

        return $data['Search'] ?? [];
    }

    public function detail($imdbID)
    {
        $response = $this->client->get('', [
            'query' => [
                'apikey' => $this->apiKey,
                'i'      => $imdbID,
                'plot'   => 'full'
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
}
