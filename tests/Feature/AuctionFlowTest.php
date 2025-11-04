<?php

use PHPUnit\Framework\TestCase;

class AuctionFlowTest extends TestCase
{
    public function testUserCanCreateAuction()
    {
        // Simulate user login
        $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password123'
        ]);

        // Create an auction
        $response = $this->post('/auctions', [
            'title' => 'Test Auction',
            'description' => 'This is a test auction.',
            'starting_price' => 1000,
            'end_time' => now()->addDays(7),
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('auctions', [
            'title' => 'Test Auction',
            'description' => 'This is a test auction.',
        ]);
    }

    public function testUserCanPlaceBidOnAuction()
    {
        // Simulate user login
        $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password123'
        ]);

        // Create an auction
        $auction = \App\Models\Auction::create([
            'title' => 'Test Auction',
            'description' => 'This is a test auction.',
            'starting_price' => 1000,
            'end_time' => now()->addDays(7),
        ]);

        // Place a bid
        $response = $this->post("/auctions/{$auction->id}/bids", [
            'amount' => 1500,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('bids', [
            'auction_id' => $auction->id,
            'amount' => 1500,
        ]);
    }

    public function testUserCanViewAuctionDetails()
    {
        // Create an auction
        $auction = \App\Models\Auction::create([
            'title' => 'Test Auction',
            'description' => 'This is a test auction.',
            'starting_price' => 1000,
            'end_time' => now()->addDays(7),
        ]);

        // View auction details
        $response = $this->get("/auctions/{$auction->id}");

        $response->assertStatus(200);
        $response->assertSee('Test Auction');
        $response->assertSee('This is a test auction.');
    }
}