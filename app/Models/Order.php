<?php

namespace App\Models;

use Database\DBConnection;

class Order
{
    private $db;

    public function __construct()
    {
        $this->db = DBConnection::getInstance();
    }

    public function createOrder($userId, $productId, $quantity, $totalPrice)
    {
        $stmt = $this->db->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $productId, $quantity, $totalPrice]);
        return $this->db->lastInsertId();
    }

    public function getOrderById($orderId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch();
    }

    public function getOrdersByUserId($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function updateOrderStatus($orderId, $status)
    {
        $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    }

    public function deleteOrder($orderId)
    {
        $stmt = $this->db->prepare("DELETE FROM orders WHERE id = ?");
        return $stmt->execute([$orderId]);
    }
}