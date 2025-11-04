<?php

namespace App\Models;

use Database\DB;

class Bid
{
    private $db;

    public function __construct()
    {
        $this->db = new DB();
    }

    public function createBid($auctionId, $userId, $amount)
    {
        $query = "INSERT INTO bids (auction_id, user_id, amount, created_at) VALUES (:auction_id, :user_id, :amount, NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':auction_id', $auctionId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':amount', $amount);
        return $stmt->execute();
    }

    public function getBidsByAuction($auctionId)
    {
        $query = "SELECT * FROM bids WHERE auction_id = :auction_id ORDER BY amount DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':auction_id', $auctionId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBid($bidId)
    {
        $query = "SELECT * FROM bids WHERE id = :bid_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':bid_id', $bidId);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function deleteBid($bidId)
    {
        $query = "DELETE FROM bids WHERE id = :bid_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':bid_id', $bidId);
        return $stmt->execute();
    }
}