INSERT INTO users (username, email, password, created_at) VALUES
('john_doe', 'john@example.com', 'hashed_password_1', NOW()),
('jane_smith', 'jane@example.com', 'hashed_password_2', NOW());

INSERT INTO products (name, description, price, created_at) VALUES
('Product 1', 'Description for product 1', 10000, NOW()),
('Product 2', 'Description for product 2', 20000, NOW());

INSERT INTO auctions (product_id, starting_price, end_time, created_at) VALUES
(1, 5000, '2023-12-31 23:59:59', NOW()),
(2, 15000, '2024-01-15 23:59:59', NOW());

INSERT INTO bids (auction_id, user_id, bid_amount, created_at) VALUES
(1, 1, 6000, NOW()),
(1, 2, 7000, NOW()),
(2, 1, 16000, NOW());

INSERT INTO orders (user_id, product_id, total_price, created_at) VALUES
(1, 1, 10000, NOW()),
(2, 2, 20000, NOW());

INSERT INTO shipments (order_id, shipment_address, status, created_at) VALUES
(1, '123 Main St, City, Country', 'Pending', NOW()),
(2, '456 Elm St, City, Country', 'Shipped', NOW());