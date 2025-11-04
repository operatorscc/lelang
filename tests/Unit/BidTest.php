<?php

use PHPUnit\Framework\TestCase;
use App\Models\Bid;

class BidTest extends TestCase
{
    protected function setUp(): void
    {
        // Set up the environment for each test
    }

    public function testCreateBid()
    {
        $bid = new Bid();
        $bid->amount = 100000;
        $bid->auction_id = 1;
        $bid->user_id = 1;

        $this->assertTrue($bid->save());
    }

    public function testBidAmountValidation()
    {
        $bid = new Bid();
        $bid->amount = -50000; // Invalid amount
        $this->assertFalse($bid->save());
    }

    public function testBidBelongsToAuction()
    {
        $bid = Bid::find(1);
        $this->assertNotNull($bid->auction);
    }

    public function testBidBelongsToUser()
    {
        $bid = Bid::find(1);
        $this->assertNotNull($bid->user);
    }

    protected function tearDown(): void
    {
        // Clean up after each test
    }
}