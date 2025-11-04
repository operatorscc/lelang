<?php
// This file displays the details of a single product in the auction website.

require_once '../../Models/Product.php';

$productId = $_GET['id'] ?? null;
$product = null;

if ($productId) {
    $product = Product::find($productId);
}

if (!$product) {
    echo "Product not found.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product->name); ?></title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <?php include '../layouts/app.php'; ?>

    <div class="product-show">
        <h1><?php echo htmlspecialchars($product->name); ?></h1>
        <img src="/uploads/<?php echo htmlspecialchars($product->image); ?>" alt="<?php echo htmlspecialchars($product->name); ?>">
        <p><?php echo htmlspecialchars($product->description); ?></p>
        <p>Starting Bid: <?php echo htmlspecialchars($product->starting_bid); ?></p>
        <p>Current Bid: <?php echo htmlspecialchars($product->current_bid); ?></p>
        <p>Ends At: <?php echo htmlspecialchars($product->end_time); ?></p>

        <form action="/bid" method="POST">
            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product->id); ?>">
            <label for="bid_amount">Your Bid:</label>
            <input type="number" name="bid_amount" id="bid_amount" required>
            <button type="submit">Place Bid</button>
        </form>
    </div>

    <?php include '../components/footer.php'; ?>
</body>
</html>