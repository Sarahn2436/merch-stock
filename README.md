# Merch stock tracker
A Laravel inventory management system built for tracking merchandise across multiple warehouses, managing supplier pricing and lead times, and recording stock movements and inter-warehouse transfers.

## features
- **product catalogue:** Full CRUD with SKU uniqueness validation, category enums, search, category filtering, and pagination
- **Suppliers and warehouses:** many-to-many tracking for supplier cost prices/lead times and per-warehouse stock levels.
- **stock movement and transfers** stock adjustments, and interwarehosue transfers with negative stock prevention
- **Dashboard** real-time stock valuation, total valuation, low stock reorder alerts, 10 latest stock movements

- ## Instalation
1. Clone the repository and install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Copy the environment file and genrate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Run migrations and seed demo data (creates 3 warehouses, 8 suppliers, 50 products, and the staff account):
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Start the local server:
   ```bash
   php artisan serve
   ```

## Seeded Login Credentials
- **Email:** `warehouse@example.com`
- **Password:** `password`

## Running Tests
Run the automated feature test suite with:
```bash
php artisan test
```
