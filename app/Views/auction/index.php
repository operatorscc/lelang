<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction Listings</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include_once '../components/header.php'; ?>

    <div class="container">
        <h1>Current Auctions</h1>
        <div class="auction-list">
            <?php foreach ($auctions as $auction): ?>
                <div class="auction-item">
                    <h2><?php echo htmlspecialchars($auction['title']); ?></h2>
                    <p><?php echo htmlspecialchars($auction['description']); ?></p>
                    <p>Starting Bid: <?php echo htmlspecialchars($auction['starting_bid']); ?></p>
                    <p>Ends At: <?php echo htmlspecialchars($auction['end_time']); ?></p>
                    <a href="/auction/detail.php?id=<?php echo $auction['id']; ?>" class="btn">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include_once '../components/footer.php'; ?>
    <script src="/js/app.js"></script>
</body>
</html>