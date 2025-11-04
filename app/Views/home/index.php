<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auction Home</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include_once(__DIR__ . '/../../components/header.php'); ?>

    <div class="container">
        <h1>Welcome to the Auction Site</h1>
        <p>Explore the latest auctions and place your bids!</p>

        <div class="auction-list">
            <!-- Auction items will be dynamically loaded here -->
            <?php foreach ($auctions as $auction): ?>
                <div class="auction-item">
                    <h2><?php echo htmlspecialchars($auction['title']); ?></h2>
                    <p><?php echo htmlspecialchars($auction['description']); ?></p>
                    <p>Current Bid: <?php echo htmlspecialchars($auction['current_bid']); ?></p>
                    <a href="/auction/detail.php?id=<?php echo $auction['id']; ?>">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php include_once(__DIR__ . '/../../components/footer.php'); ?>
    <script src="/js/app.js"></script>
</body>
</html>