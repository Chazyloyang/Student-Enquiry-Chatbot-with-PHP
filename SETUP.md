# Quick Setup Guide

## Step 1: Install Dependencies

```bash
composer install
```

## Step 2: Environment Setup

Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

Or on Linux/Mac:
```bash
cp .env.example .env
```

## Step 3: Generate Application Key

```bash
php artisan key:generate
```

## Step 4: Configure Database

Edit the `.env` file and update these lines:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=college_chatbot
DB_USERNAME=root
DB_PASSWORD=your_password
```

## Step 5: Create Database

Create a new MySQL database named `college_chatbot` (or whatever you specified in step 4).

## Step 6: Run Migrations

```bash
php artisan migrate
```

This will create the necessary tables:
- `conversations`
- `messages`
- `enquiries`

## Step 7: Start the Server

```bash
php artisan serve
```

## Step 8: Access the Application

Open your browser and go to: `http://localhost:8000`

## Customization

### Update College Information

Edit `app/Http/Controllers/ChatbotController.php` and update the knowledge base responses with your actual:
- College address
- Phone number
- Email address
- Office hours

### Add More Topics

Add new entries to the `$knowledgeBase` array in `ChatbotController.php`:

```php
'new_topic' => [
    'keywords' => ['keyword1', 'keyword2'],
    'response' => 'Your response here'
],
```

## Troubleshooting

- **Error: Class not found**: Run `composer install`
- **Database connection error**: Check your `.env` database credentials
- **500 Error**: Make sure you've run `php artisan key:generate` and `php artisan migrate`
