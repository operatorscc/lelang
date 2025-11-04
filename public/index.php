<?php
require_once '../config/app.php';
require_once '../config/database.php';
require_once '../app/Controllers/HomeController.php';
require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/ProductController.php';
require_once '../app/Controllers/AuctionController.php';
require_once '../app/Controllers/BidController.php';
require_once '../app/Controllers/OrderController.php';
require_once '../app/Controllers/Api/RajaOngkirController.php';

// Initialize the application
$app = new App();

// Define routes
require_once '../routes/web.php';

// Run the application
$app->run();
?>