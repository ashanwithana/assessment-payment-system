# Payment Notification & Payout System

A Laravel-based application for processing payment CSV uploads, converting currencies to USD using a third-party API, generating invoices, and sending them via email with queued processing.

---

## Requirements

- PHP 8.1+
- Composer
- Node.js & npm (for frontend build)
- Laravel 11
- Redis (optional, depending on queue driver)

---

##  Setup Instructions

1. **Clone the repository**

```
git clone https://github.com/ashanwithana/assessment-payment-system.git
cd assessment-payment-system
```

2. **Install backend dependencies**

```
composer install
```

3. **Install frontend dependencies**

```
npm install
npm run dev
```

4. **Create a .env file and configure it(SMTP and S3):**

```
cp .env.example .env
```

54. **Generate app key, migrate database**

```
php artisan key:generate
php artisan migrate
```

## Testing the App

1. **Start Server**

```
php artisan serve
php artisan queue:work
```

## Feed Data

1. **Create a User With Breeze Interface**

```
http://127.0.0.1:8000/resgister
```

2. **Download the Sample CSV in the Folder and Upload it**

```
http://127.0.0.1:8000/upload
```

3. **Check the Payments**

```
http://127.0.0.1:8000/payments
```

3. **Run the Scheduled task manualy**

```
php artisan payout:process
```

4. **Check the Invoices**

```
http://127.0.0.1:8000/invoices
```