<?php

namespace App\Services;

use GuzzleHttp\Client;

class RajaOngkirService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('rajaongkir.api_key');
        $this->client = new Client([
            'base_uri' => 'https://api.rajaongkir.com/starter/',
        ]);
    }

    public function getProvinces()
    {
        $response = $this->client->request('GET', 'province', [
            'headers' => [
                'key' => $this->apiKey,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function getCities($provinceId)
    {
        $response = $this->client->request('GET', 'city?province=' . $provinceId, [
            'headers' => [
                'key' => $this->apiKey,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }

    public function calculateShippingCost($origin, $destination, $weight, $courier)
    {
        $response = $this->client->request('POST', 'cost', [
            'headers' => [
                'key' => $this->apiKey,
                'Content-Type' => 'application/x-www-form-urlencoded',
            ],
            'form_params' => [
                'origin' => $origin,
                'destination' => $destination,
                'weight' => $weight,
                'courier' => $courier,
            ],
        ]);

        return json_decode($response->getBody(), true);
    }
}