# Shopee-like Auction PHP Project

This project is a PHP-based auction website inspired by the Shopee interface. It allows users to participate in auctions, place bids, and manage their orders. The application is integrated with the Raja Ongkir API for shipping cost calculations.

## Features

- User authentication (login and registration)
- Product listing and details
- Auction creation and management
- Bidding functionality
- Order processing and history
- Integration with Raja Ongkir for shipping costs

## Project Structure

```
shopee-like-auction-php
├── app
│   ├── Controllers
│   ├── Models
│   ├── Services
│   └── Views
├── public
│   ├── index.php
│   ├── css
│   ├── js
│   └── uploads
├── config
├── routes
├── database
├── resources
├── tests
├── scripts
├── docs
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
├── phpunit.xml
├── Dockerfile
└── docker-compose.yml
```

## Installation

1. Clone the repository:
   ```
   git clone <repository-url>
   cd shopee-like-auction-php
   ```

2. Install dependencies using Composer:
   ```
   composer install
   ```

3. Set up the environment file:
   ```
   cp .env.example .env
   ```

4. Configure your database settings in `config/database.php`.

5. Run database migrations:
   ```
   ./scripts/migrate.sh
   ```

6. Seed the database with sample data (optional):
   ```
   mysql -u <username> -p <database_name> < database/seeds/seed_sample_data.sql
   ```

7. Start the application:
   ```
   php -S localhost:8000 -t public
   ```

## Usage

- Access the application at `http://localhost:8000`.
- Register a new account or log in to an existing account.
- Browse products and participate in auctions.

## Contributing

Contributions are welcome! Please open an issue or submit a pull request for any improvements or features.

## License

This project is licensed under the MIT License. See the LICENSE file for details.