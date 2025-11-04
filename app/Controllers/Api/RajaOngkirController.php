<?php

namespace App\Controllers\Api;

use App\Services\RajaOngkirService;

class RajaOngkirController
{
    protected $rajaOngkirService;

    public function __construct()
    {
        $this->rajaOngkirService = new RajaOngkirService();
    }

    public function getCost($origin, $destination, $weight, $courier)
    {
        $cost = $this->rajaOngkirService->calculateShippingCost($origin, $destination, $weight, $courier);
        return json_encode($cost);
    }

    public function getProvinces()
    {
        $provinces = $this->rajaOngkirService->getProvinces();
        return json_encode($provinces);
    }

    public function getCities($provinceId)
    {
        $cities = $this->rajaOngkirService->getCities($provinceId);
        return json_encode($cities);
    }
}