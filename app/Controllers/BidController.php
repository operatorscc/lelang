<?php

namespace App\Controllers;

use App\Models\Bid;
use App\Models\Auction;
use App\Models\User;
use Exception;

class BidController
{
    public function placeBid($auctionId, $userId, $amount)
    {
        try {
            $auction = Auction::find($auctionId);
            if (!$auction) {
                throw new Exception("Auction not found.");
            }

            if ($amount <= $auction->current_bid) {
                throw new Exception("Bid amount must be higher than the current bid.");
            }

            $bid = new Bid();
            $bid->auction_id = $auctionId;
            $bid->user_id = $userId;
            $bid->amount = $amount;
            $bid->save();

            $auction->current_bid = $amount;
            $auction->save();

            return [
                'status' => 'success',
                'message' => 'Bid placed successfully.',
                'bid' => $bid
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    public function getBids($auctionId)
    {
        $bids = Bid::where('auction_id', $auctionId)->get();
        return [
            'status' => 'success',
            'bids' => $bids
        ];
    }
}