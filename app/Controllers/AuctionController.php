<?php

namespace App\Controllers;

use App\Models\Auction;
use App\Models\Bid;
use App\Models\Product;
use App\Models\Order;
use App\Services\RajaOngkirService;

class AuctionController
{
    protected $auctionModel;
    protected $bidModel;
    protected $productModel;
    protected $orderModel;
    protected $rajaOngkirService;

    public function __construct()
    {
        $this->auctionModel = new Auction();
        $this->bidModel = new Bid();
        $this->productModel = new Product();
        $this->orderModel = new Order();
        $this->rajaOngkirService = new RajaOngkirService();
    }

    public function index()
    {
        $auctions = $this->auctionModel->getAllAuctions();
        // Load the auction index view with auctions data
        require_once '../app/Views/auction/index.php';
    }

    public function detail($id)
    {
        $auction = $this->auctionModel->getAuctionById($id);
        $bids = $this->bidModel->getBidsByAuctionId($id);
        // Load the auction detail view with auction and bids data
        require_once '../app/Views/auction/detail.php';
    }

    public function create()
    {
        // Logic to create a new auction
        // Validate input and save auction to the database
    }

    public function placeBid($auctionId, $userId, $amount)
    {
        // Logic to place a bid on an auction
        // Validate bid amount and save bid to the database
    }

    public function completeAuction($id)
    {
        // Logic to complete the auction and process the order
    }
}