<?php
// detail.php - Auction Detail View

// Assuming we have an auction object passed to this view
// $auction = ...; // Fetch auction details from the controller

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction Detail - <?php echo htmlspecialchars($auction->title); ?></title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include_once '../components/header.php'; ?>

    <div class="container">
        <h1><?php echo htmlspecialchars($auction->title); ?></h1>
        <p><?php echo htmlspecialchars($auction->description); ?></p>
        <p>Starting Bid: <?php echo htmlspecialchars($auction->starting_bid); ?></p>
        <p>Current Bid: <?php echo htmlspecialchars($auction->current_bid); ?></p>
        <p>Ends At: <?php echo htmlspecialchars($auction->end_time); ?></p>

        <h2>Bids</h2>
        <ul>
            <?php foreach ($auction->bids as $bid): ?>
                <li><?php echo htmlspecialchars($bid->amount); ?> by <?php echo htmlspecialchars($bid->user->name); ?> at <?php echo htmlspecialchars($bid->created_at); ?></li>
            <?php endforeach; ?>
        </ul>

        <form action="/auction/bid" method="POST">
            <input type="hidden" name="auction_id" value="<?php echo htmlspecialchars($auction->id); ?>">
            <label for="bid_amount">Your Bid:</label>
            <input type="number" name="bid_amount" id="bid_amount" required>
            <button type="submit">Place Bid</button>
        </form>
    </div>

    <?php include_once '../components/footer.php'; ?>
</body>
</html>