# Entity-Relationship Diagram (ERD) for Auction Website

## Entities

### User
- **user_id** (Primary Key)
- username
- password
- email
- created_at
- updated_at

### Product
- **product_id** (Primary Key)
- name
- description
- price
- user_id (Foreign Key)
- created_at
- updated_at

### Auction
- **auction_id** (Primary Key)
- product_id (Foreign Key)
- starting_price
- current_price
- start_time
- end_time
- user_id (Foreign Key)
- created_at
- updated_at

### Bid
- **bid_id** (Primary Key)
- auction_id (Foreign Key)
- user_id (Foreign Key)
- bid_amount
- bid_time

### Order
- **order_id** (Primary Key)
- auction_id (Foreign Key)
- user_id (Foreign Key)
- total_price
- order_status
- created_at
- updated_at

### Shipment
- **shipment_id** (Primary Key)
- order_id (Foreign Key)
- shipment_address
- shipment_status
- tracking_number
- created_at
- updated_at

## Relationships
- A **User** can create multiple **Products**.
- A **Product** can have one **Auction**.
- An **Auction** can have multiple **Bids**.
- A **User** can place multiple **Bids** on different **Auctions**.
- An **Auction** can result in one **Order**.
- A **User** can have multiple **Orders**.
- An **Order** can have one **Shipment**.