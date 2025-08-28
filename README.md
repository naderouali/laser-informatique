# Laser Order Management API (PHP)

A RESTful API for managing laser cutting products and orders, built with PHP 8.1+ and MySQL.

## 🚀 Features

- **Product Management**: Create and list laser cutting products
- **Order Management**: Create orders with multiple products
- **Input Validation**: Robust validation for prices and product arrays
- **RESTful API**: Clean JSON endpoints
- **Testing**: Full test coverage with PHPUnit
- **Documentation**: OpenAPI specification and Postman collection

## 📋 Requirements

- **XAMPP** (Apache + MySQL + PHP 8.1+)
- **MySQL** running on port 3307 (default XAMPP setup)
- **Composer** (for dependencies and testing)

## 🛠️ Quick Start (XAMPP)

### 1. Setup Database

1. **Start XAMPP**: Start Apache and MySQL services
2. **Create Database**: In phpMyAdmin, create database `order_api`
3. **Create User**: Run this SQL in phpMyAdmin:
   ```sql
   CREATE USER 'laser_user'@'localhost' IDENTIFIED BY 'laser_pass';
   GRANT ALL PRIVILEGES ON order_api.* TO 'laser_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### 2. Setup Project

1. **Clone/Download** the project to `C:\xampp\htdocs\laser-order-management`
2. **Install Dependencies**:
   ```powershell
   cd src
   composer install
   ```
3. **Run Migrations**:
   ```powershell
   C:\xampp\php\php.exe cli/migrate.php
   ```

### 3. Test the API

**Base URL**: `http://localhost/laser-order-management/src/public`

**Test with Postman**:
- Import `postman_collection.json` for ready-to-use requests
- Set the `AUTH_TOKEN` variable in Postman if authentication is enabled

**Test with curl**:
```bash
# List products
curl -X GET "http://localhost/laser-order-management/src/public/api/products"

# Create product
curl -X POST "http://localhost/laser-order-management/src/public/api/products" \
  -H "Content-Type: application/json" \
  -d '{"name": "Laser Cutter Pro X1", "price": 2499.99}'

# List orders
curl -X GET "http://localhost/laser-order-management/src/public/api/orders"

# Create order
curl -X POST "http://localhost/laser-order-management/src/public/api/orders" \
  -H "Content-Type: application/json" \
  -d '{"products": [1, 2]}'
```

**API Endpoints**:

#### Products
- **GET** `/api/products` - List all products
- **POST** `/api/products` - Create product
  ```json
  {
    "name": "Laser Cutter Pro X1",
    "price": 2499.99
  }
  ```

#### Orders
- **GET** `/api/orders` - List all orders
- **POST** `/api/orders` - Create order
  ```json
  {
    "products": [1, 2]
  }
  ```

## 🧪 Testing

### Run Tests
```powershell
# Using Composer (recommended)
cd src
composer test

# Or using custom test runner
cd ..
C:\xampp\php\php.exe run_tests.php
```

### Test Coverage
- ✅ Product validation (price > 0)
- ✅ Order validation (non-empty products array)
- ✅ Database connectivity
- ✅ API endpoints

## 📁 Project Structure

```
laser-order-management/
├── src/
│   ├── app/
│   │   ├── Controllers/     # API controllers
│   │   ├── Services/        # Business logic
│   │   ├── Models/          # Data models
│   │   └── Database/        # Database connection
│   ├── public/              # Web root (index.php)
│   ├── scripts/
│   │   └── migrate.sql      # Database schema
│   └── tests/               # PHPUnit tests
├── openapi.yaml             # API specification
├── postman_collection.json  # Postman collection
└── README.md
```

## 🔧 Configuration

### Database Settings
The app uses these defaults (no .env file needed):
- **Host**: `localhost`
- **Port**: `3307` (XAMPP default)
- **Database**: `order_api`
- **User**: `laser_user`
- **Password**: `laser_pass`

### Custom Configuration
Create `src/.env` to override defaults:
```ini
DB_HOST=localhost
DB_PORT=3307
DB_DATABASE=order_api
DB_USERNAME=laser_user
DB_PASSWORD=laser_pass
AUTH_TOKEN=your_token_here
```

## 📚 API Documentation

- **OpenAPI Spec**: `openapi.yaml`
- **Postman Collection**: `postman_collection.json`
- **Health Check**: `GET /` returns `{"status":"ok"}`

## 🎯 Example Usage

### Using curl:

1. **Create Products**:
   ```bash
   curl -X POST "http://localhost/laser-order-management/src/public/api/products" \
     -H "Content-Type: application/json" \
     -d '{"name": "Laser Engraver", "price": 899.99}'
   ```

2. **List Products**:
   ```bash
   curl -X GET "http://localhost/laser-order-management/src/public/api/products"
   # Returns: {"data":[{"id":1,"name":"Laser Engraver","price":"899.99"}]}
   ```

3. **Create Order**:
   ```bash
   curl -X POST "http://localhost/laser-order-management/src/public/api/orders" \
     -H "Content-Type: application/json" \
     -d '{"products": [1]}'
   # Returns: {"data":{"id":1,"products":[1],"total_price":"899.99"}}
   ```

### Using Postman:
1. Import the `postman_collection.json` file
2. Update the collection variable `AUTH_TOKEN` if authentication is enabled
3. Run the requests in sequence: Create products → List products → Create order → List orders

## 🚀 Deployment

This project is optimized for XAMPP development. For production deployment:
1. Configure proper database credentials
2. Set up Apache/Nginx with proper routing
3. Enable authentication (set `AUTH_TOKEN` in .env)
4. Configure SSL certificates

## 🔧 Troubleshooting

### Common Issues

**Database Connection Failed**
- Ensure MySQL is running on port 3307
- Verify database `order_api` exists
- Check user `laser_user` has proper permissions

**404 Not Found**
- Verify project is in `C:\xampp\htdocs\laser-order-management`
- Check Apache is running
- Ensure URL path is correct: `http://localhost/laser-order-management/src/public/api/products`

**401 Unauthorized**
- Set `AUTH_TOKEN` in `src/.env` file
- Include `Authorization: Bearer your_token` header in requests

**Validation Errors**
- Product name must not be empty
- Product price must be greater than 0
- Order products array must not be empty
- All product IDs must exist in database

### Testing Checklist
- [ ] XAMPP Apache and MySQL running
- [ ] Database created and migrated
- [ ] Dependencies installed (`composer install`)
- [ ] Health check works: `GET /`
- [ ] Can create and list products
- [ ] Can create and list orders
- [ ] Tests pass: `composer test`

---

**Status**: ✅ Production Ready | **Last Updated**: 2024


