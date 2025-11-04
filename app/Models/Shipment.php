<?php

namespace App\Models;

class Shipment
{
    private $id;
    private $orderId;
    private $trackingNumber;
    private $carrier;
    private $status;
    private $createdAt;
    private $updatedAt;

    public function __construct($orderId, $trackingNumber, $carrier, $status)
    {
        $this->orderId = $orderId;
        $this->trackingNumber = $trackingNumber;
        $this->carrier = $carrier;
        $this->status = $status;
        $this->createdAt = date('Y-m-d H:i:s');
        $this->updatedAt = date('Y-m-d H:i:s');
    }

    public function getId()
    {
        return $this->id;
    }

    public function getOrderId()
    {
        return $this->orderId;
    }

    public function getTrackingNumber()
    {
        return $this->trackingNumber;
    }

    public function getCarrier()
    {
        return $this->carrier;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    public function setStatus($status)
    {
        $this->status = $status;
        $this->updatedAt = date('Y-m-d H:i:s');
    }
}