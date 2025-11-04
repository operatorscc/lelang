<?php
// This file displays a list of products available for auction.

require_once '../../Models/Product.php';

$products = Product::all(); // Fetch all products from the database

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include '../layouts/app.php'; ?>

    <div class="container">
        <h1>Product List</h1>
        <div class="product-list">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <h2><?php echo htmlspecialchars($product->name); ?></h2>
                        <p><?php echo htmlspecialchars($product->description); ?></p>
                        <p>Starting Bid: <?php echo htmlspecialchars($product->starting_bid); ?></p>
                        <a href="/product/show.php?id=<?php echo $product->id; ?>">View Details</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products available for auction at this time.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
</body>
</html>