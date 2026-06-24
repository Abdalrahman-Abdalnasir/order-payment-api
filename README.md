# Order & Payment Management API

A Laravel REST API for managing orders and payments with JWT authentication and an extensible payment gateway architecture using the **Strategy Pattern**.

## Features

- **Authentication** — JWT-based register, login, logout, and profile
- **Order Management** — CRUD with automatic total calculation, status filtering, and pagination
- **Payment Processing** — Simulated gateway processing via pluggable strategies
- **Business Rules**
  - Payments only allowed for **confirmed** orders
  - Orders with payments **cannot be deleted**
- **Validation** — Form requests with meaningful error messages
- **Testing** — Unit and feature tests including gateway logic

## Requirements

- PHP 8.3+
- Composer
- SQLite (default) or MySQL/PostgreSQL

## Setup

```bash
# Clone the repository
git clone <repository-url>
cd order-payment-api

# Install dependencies
composer install

# Environment
cp .env.example .env
php artisan key:generate
php artisan jwt:secret

# Database (SQLite is configured by default)
touch database/database.sqlite   # skip if file exists
php artisan migrate

# Seed demo user (optional)
php artisan db:seed

# Run the server
php artisan serve

# Build frontend assets (dashboard UI)
npm install
npm run build
# For development with hot reload:
# npm run dev
```

The API base URL is: `http://localhost:8000/api`

## Running Tests

```bash
php artisan test
# or
composer test
```

## API Endpoints

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register a new user |
| POST | `/api/auth/login` | Login and receive JWT |
| GET | `/api/auth/me` | Get authenticated user (auth required) |
| POST | `/api/auth/logout` | Invalidate token (auth required) |

### Orders (auth required)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/orders` | List orders (`?status=pending\|confirmed\|cancelled`, `?per_page=15`) |
| POST | `/api/orders` | Create order |
| GET | `/api/orders/{id}` | View order |
| PUT/PATCH | `/api/orders/{id}` | Update order |
| DELETE | `/api/orders/{id}` | Delete order (only if no payments) |

### Payments (auth required)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/payments` | List payments (`?order_id=1`, `?per_page=15`) |
| GET | `/api/payments/{payment_id}` | View payment by payment ID |
| POST | `/api/orders/{order_id}/payments` | Process payment for an order |

## Payment Gateway Extensibility

The payment system uses the **Strategy Pattern** to keep gateway logic isolated and swappable.

### Architecture

```
PaymentGatewayInterface
├── CreditCardGateway
├── PayPalGateway
└── (your new gateway)

PaymentGatewayManager  →  resolves gateway by payment_method
PaymentService         →  orchestrates payment flow
```

### How to Add a New Gateway

1. **Create a gateway class** implementing `PaymentGatewayInterface`:

```php
// app/Payments/Gateways/StripeGateway.php
namespace App\Payments\Gateways;

use App\Enums\PaymentMethod;
use App\Payments\Contracts\PaymentGatewayInterface;
use App\Payments\DataTransferObjects\PaymentGatewayResult;

class StripeGateway implements PaymentGatewayInterface
{
    public function getName(): string
    {
        return 'stripe';
    }

    public function supports(string $paymentMethod): bool
    {
        return $paymentMethod === 'stripe';
    }

    public function process(string $paymentId, float $amount, array $metadata = []): PaymentGatewayResult
    {
        // Call Stripe API using config('payment.gateways.stripe')
        // Return PaymentGatewayResult with status, transactionReference, response
    }
}
```

2. **Register the gateway** in `AppServiceProvider`:

```php
return new PaymentGatewayManager([
    $app->make(CreditCardGateway::class),
    $app->make(PayPalGateway::class),
    $app->make(StripeGateway::class),  // add here
]);
```

3. **Add configuration** in `config/payment.php` and `.env`:

```php
'method_map' => [
    'stripe' => 'stripe',
],
'gateways' => [
    'stripe' => [
        'enabled' => env('PAYMENT_STRIPE_ENABLED', true),
        'secret_key' => env('PAYMENT_STRIPE_SECRET_KEY'),
    ],
],
```

4. **Add the payment method** to `App\Enums\PaymentMethod` enum.

5. **Update validation** in `ProcessPaymentRequest` if the gateway requires specific metadata.

No changes are required in controllers or `PaymentService`.

### Simulated Gateway Behavior (Demo)

| Gateway | Success condition | Failure condition |
|---------|-------------------|-------------------|
| Credit Card | Valid Luhn card number with **even** last digit (e.g. `4242424242424242`) | Invalid Luhn or **odd** last digit (e.g. `4111111111111111`) |
| PayPal | Valid email without `fail` in address | Email contains `fail` or invalid format |

## Configuration

Payment gateway credentials are configured via environment variables:

```env
PAYMENT_CREDIT_CARD_API_KEY=
PAYMENT_CREDIT_CARD_API_SECRET=
PAYMENT_PAYPAL_CLIENT_ID=
PAYMENT_PAYPAL_CLIENT_SECRET=
PAYMENT_PAYPAL_MODE=sandbox
```

## Postman Collection

Import either file into Postman (both are identical):

- `Order-Payment-API.postman_collection.json` (project root — easiest to find)
- `docs/postman/Order-Payment-API.postman_collection.json`

**How to import in Postman:**
1. Open Postman → **Import** (top left)
2. Click **Upload Files** or drag the `.json` file
3. Select `Order-Payment-API.postman_collection.json`
4. Click **Import**

The collection includes:

- Authentication, Orders, and Payments folders
- Example success and error responses
- Pre-configured `base_url` and `access_token` variables

## Web Dashboard (Demo UI)

| URL | Description |
|-----|-------------|
| `http://localhost:8000/login` | Login page |
| `http://localhost:8000/register` | Register page |
| `http://localhost:8000/dashboard` | Orders & payments dashboard |

`/` redirects to `/login`.

**Demo credentials** (after running `php artisan db:seed`):

- Email: `admin@example.com`
- Password: `password`

The dashboard consumes the same JWT-protected API endpoints.

## Assumptions

- Orders store customer details (name, email, phone) at creation time
- Payment simulation is used instead of real third-party API calls
- JWT is the sole authentication mechanism for the API
- Order totals are recalculated when items are updated
- A custom `payment_id` can be supplied; otherwise a UUID is generated

## Project Structure

```
app/
├── Enums/                  # OrderStatus, PaymentStatus, PaymentMethod
├── Exceptions/             # Domain-specific exceptions
├── Http/
│   ├── Controllers/Api/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Payments/
│   ├── Contracts/          # PaymentGatewayInterface
│   ├── DataTransferObjects/
│   └── Gateways/           # Strategy implementations
├── Repositories/
└── Services/
```

## License

MIT
