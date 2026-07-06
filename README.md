# WooCommerce Shop — WordPress Docker Environment

A local WooCommerce ecommerce development environment using Docker Compose with Apache, MySQL 8, and phpMyAdmin.

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running

## Services

| Service    | URL                                    | Description                    |
|------------|----------------------------------------|--------------------------------|
| WordPress  | http://localhost:808                   | WooCommerce storefront         |
| WP Admin   | http://localhost:808/wp-admin          | Store & plugin management      |
| phpMyAdmin | http://localhost:8083                  | Database management UI         |

---

## Getting Started

### Step 1 - Configure credentials

Open `.env` and update the database credentials before starting for the first time:

```env
MYSQL_DATABASE=wordpress
MYSQL_USER=wordpress
MYSQL_PASSWORD=your_secure_password
MYSQL_ROOT_PASSWORD=your_secure_root_password
```

> **Note:** Keep `.env` out of version control. Add it to `.gitignore` if using Git.

---

### Step 2 - Start the environment

Open a terminal in the project root (`wordpress Docker/`) and run:

```bash
docker compose up -d
```

Docker will:
1. Pull the required images on first run (this may take a minute)
2. Start MySQL and wait until it is healthy
3. Start WordPress (auto-generates `wp-config.php` using your `.env` credentials)
4. Start phpMyAdmin

---

### Step 3 - Complete the WordPress installation

1. Open **http://localhost:808** in your browser
2. Select your language and click **Continue**
3. Fill in:
   - **Site Title** - your store name
   - **Username** - admin username
   - **Password** - strong admin password
   - **Email** - your email address
4. Click **Install WordPress**
5. Log in at **http://localhost:808/wp-admin**

---

### Step 4 - Install & Set Up WooCommerce

1. Go to **Plugins → Add New** in WP Admin
2. Search for **WooCommerce**, install and activate it
3. Follow the WooCommerce setup wizard:
   - Store location and currency
   - Payment methods (Stripe, PayPal, etc.)
   - Shipping zones and rates
4. Add your first products under **Products → Add New**
5. Your storefront is live at **http://localhost:808/shop**

---

### Step 5 - Access phpMyAdmin (optional)

1. Open **http://localhost:8083**
2. Log in with the `MYSQL_USER` and `MYSQL_PASSWORD` values from your `.env`

---

## Daily Usage

### Start containers
```bash
docker compose up -d
```

### Stop containers (data is preserved)
```bash
docker compose down
```

### Stop containers AND delete the database volume
```bash
docker compose down -v
```
> **Warning:** This permanently deletes all store data (orders, products, customers).

### View logs
```bash
# All services
docker compose logs -f

# Single service
docker compose logs -f wordpress
docker compose logs -f db
```

### Restart a single service
```bash
docker compose restart wordpress
```

---

## Project Structure

```
wp-shop/
+-- docker-compose.yml        # Service definitions
+-- .env                      # Database credentials (do not commit)
+-- .dockerignore             # Files excluded from Docker build context
+-- wordpress/                # WordPress files (mounted into the container)
    +-- wp-config.php         # Auto-generated on first start
    +-- wp-content/
        +-- plugins/
            +-- woocommerce/  # WooCommerce plugin
        +-- themes/           # Active storefront theme
        +-- uploads/          # Product images & media
```

---

## Troubleshooting

### WordPress shows a database connection error
- MySQL may still be starting up. Wait 20-30 seconds and refresh.
- Check that the credentials in `.env` match what WordPress is using:
  ```bash
  docker compose logs db
  docker compose logs wordpress
  ```

### WooCommerce pages return 404
- Go to **Settings → Permalinks** in WP Admin and click **Save Changes** to flush rewrite rules.

### Port already in use
Change the host port in `docker-compose.yml`:
```yaml
ports:
  - "9090:80"   # Change 808 to any free port
```

### Reset everything and start fresh
```bash
docker compose down -v
docker compose up -d
```
This removes the database volume and regenerates `wp-config.php`.