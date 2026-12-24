# FlowX Platform - PHP Backend Integration Guide

## Overview
This document describes the complete PHP backend for the FlowX money transfer and mobile services platform.

## Database Setup

### Step 1: Initial Database Setup
1. Open your browser and navigate to: `http://localhost/My Project/db_setup.php`
2. This will automatically create the database and all required tables
3. You should see a success message

### Database Structure

The system uses the following tables:

#### `users`
- Stores user account information
- Fields: id, username, email, password, phone, full_name, account_balance, account_type, status, created_at, updated_at

#### `transactions`
- Records all transactions (transfers, airtime, bundles)
- Fields: id, user_id, transaction_type, sender_network, receiver_network, amount, recipient_phone, recipient_name, status, reference_number, created_at, updated_at

#### `bundles`
- Stores available data bundles
- Fields: id, network, bundle_name, data_volume, validity, price, description, category, is_active, created_at

#### `airtime`
- Stores available airtime denominations
- Fields: id, network, amount, price, is_active, created_at

## Configuration

### config.php
Main configuration file with database credentials.

**Important**: Update these values with your actual database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flowx_db');
```

## PHP Files & APIs

### 1. auth.php - Authentication
Handles user registration and login.

**Endpoints:**
- `POST /auth.php` with action='register' - User registration
- `POST /auth.php` with action='login' - User login
- `POST /auth.php` with action='logout' - User logout

**Parameters for Registration:**
```
action=register
username=username
email=email@example.com
password=password
full_name=Full Name
phone=phone_number
```

**Parameters for Login:**
```
action=login
username=username_or_email
password=password
```

**Response:**
```json
{
  "success": true/false,
  "message": "description",
  "redirect": "main.html"
}
```

### 2. transfers.php - Money Transfer
Handles cross-network money transfers.

**Endpoints:**
- `POST /transfers.php` with action='transfer' - Process transfer
- `POST /transfers.php` with action='history' - Get transfer history

**Parameters for Transfer:**
```
action=transfer
sender_network=MTN|Orange
receiver_network=Orange|MTN
amount=5000
recipient_phone=67XXXXXXXX
recipient_name=John Doe
```

**Response:**
```json
{
  "success": true/false,
  "message": "description",
  "reference": "TRF20250831120000XXXX",
  "amount": 5000,
  "recipient": "67XXXXXXXX"
}
```

### 3. airtime.php - Airtime Purchase
Handles airtime purchase transactions.

**Endpoints:**
- `POST /airtime.php` with action='purchase' - Purchase airtime
- `POST /airtime.php` with action='get_options' - Get available airtime options
- `POST /airtime.php` with action='history' - Get airtime history

**Parameters for Purchase:**
```
action=purchase
network=MTN|Orange|Camtel
phone_number=67XXXXXXXX
amount=500|1000|2000|5000|10000
```

**Response:**
```json
{
  "success": true/false,
  "message": "description",
  "reference": "AIR20250831120000XXXX",
  "amount": "500",
  "network": "MTN",
  "phone": "67XXXXXXXX",
  "price_paid": 500
}
```

### 4. bundles_process.php - Data Bundles
Handles data bundle purchases.

**Endpoints:**
- `POST /bundles_process.php` with action='get_bundles' - Get available bundles
- `POST /bundles_process.php` with action='purchase' - Purchase bundle
- `POST /bundles_process.php` with action='history' - Get purchase history

**Parameters for Get Bundles:**
```
action=get_bundles
network=MTN|Orange (optional)
category=month|week|day|good_deal (optional)
```

**Parameters for Purchase:**
```
action=purchase
bundle_id=1
phone_number=67XXXXXXXX
```

**Response:**
```json
{
  "success": true/false,
  "message": "description",
  "reference": "BND20250831120000XXXX",
  "bundle_name": "Bundle Name",
  "data_volume": "1GB",
  "validity": "7 Days",
  "network": "MTN",
  "phone": "67XXXXXXXX",
  "price_paid": 1000
}
```

### 5. transactions.php - Transaction Management
Manages and retrieves transaction history.

**Endpoints:**
- `POST /transactions.php` with action='get_all' - Get all transactions
- `POST /transactions.php` with action='get_by_type' - Get transactions by type
- `POST /transactions.php` with action='get_reference' - Get single transaction by reference
- `POST /transactions.php` with action='get_balance' - Get current account balance
- `POST /transactions.php` with action='get_statistics' - Get transaction statistics
- `POST /transactions.php` with action='get_summary' - Get recent transaction summary

**Parameters:**
```
action=get_all
limit=20 (optional)
offset=0 (optional)
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "transaction_type": "transfer",
      "amount": 5000,
      "status": "completed",
      "reference_number": "TRF20250831120000XXXX",
      "created_at": "2025-08-31 12:00:00"
    }
  ]
}
```

### 6. login.php - Login/Registration Page
Provides user interface for login and registration.

**Features:**
- User registration form
- User login form
- Form validation
- Error/success messages

## HTML File Integration

### How Pages Connect to PHP:

#### transfer.html
- Form submission sends data to `transfers.php`
- Uses AJAX to submit transfer requests
- Displays success/error messages
- Shows transaction reference number

#### bundles.html
- Dynamically loads bundles from `bundles_process.php`
- Filter by network and category
- Search functionality
- Purchase modal for confirmation
- Stores selected bundle ID for purchase

#### airtime.html
- Form submission sends data to `airtime.php`
- Allows selection of network, amount, and phone number
- Shows purchase confirmation

#### login.php
- Provides login and registration interfaces
- Sends credentials to `auth.php`
- Redirects to main.html on successful login

## Security Features

1. **Password Hashing**: Uses bcrypt for secure password storage
2. **Session Management**: Automatic session timeout after 1 hour
3. **SQL Injection Prevention**: Uses prepared statements
4. **Input Validation**: Validates all user inputs
5. **User Status Checks**: Verifies account status before transactions

## Session Management

- Users must be logged in to perform transactions
- Session is automatically checked by `Auth::is_logged_in()`
- Session times out after 3600 seconds (1 hour) of inactivity
- User information stored in `$_SESSION` array

## JavaScript Integration

All HTML files include JavaScript code that:
1. Sends form data via AJAX/Fetch API
2. Handles responses from PHP files
3. Displays success/error messages
4. Redirects users to appropriate pages
5. Validates form inputs on client side

## Testing the System

### Test Workflow:

1. **Register User**
   - Go to http://localhost/My Project/login.php
   - Click "Sign up"
   - Fill in registration form
   - Submit

2. **Login**
   - Use registered credentials
   - Should redirect to main.html

3. **Make Transfer**
   - Go to Transfer page
   - Fill in transfer details
   - Submit form
   - Should see success message with reference number

4. **Buy Airtime**
   - Go to Airtime page
   - Select network, amount, phone
   - Submit
   - Should see confirmation

5. **Buy Bundle**
   - Go to Bundles page
   - Select bundle
   - Click "Buy Now"
   - Enter phone number
   - Confirm purchase

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify credentials in config.php
- Ensure database exists

### PHP Files Not Found
- Verify all PHP files are in the project root
- Check file permissions

### Session Issues
- Clear browser cookies
- Check PHP session settings
- Verify session directory has write permissions

### AJAX Errors
- Check browser console for errors
- Verify PHP files are accessible
- Check that forms are sending correct parameters

## File Structure
```
My Project/
├── config.php              (Database configuration)
├── db_setup.php            (Database initialization)
├── auth.php                (Authentication)
├── transfers.php           (Money transfer)
├── airtime.php             (Airtime purchase)
├── bundles_process.php     (Bundle management)
├── transactions.php        (Transaction history)
├── login.php               (Login/Register UI)
├── main.html               (Homepage)
├── transfer.html           (Transfer page)
├── bundles.html            (Bundles page)
├── airtime.html            (Airtime page)
├── styles.css              (Main styles)
├── transfer.css            (Transfer styles)
├── bundles.css             (Bundles styles)
└── airtime.css             (Airtime styles)
```

## Next Steps

1. Update database credentials in config.php
2. Run db_setup.php to create database tables
3. Test the login page
4. Test transfer, airtime, and bundles functionality
5. Monitor transaction logs for debugging

## Support & Maintenance

- All transactions are logged in the database
- Check transaction status for debugging
- Monitor account balances
- Regularly backup database
- Update PHP security patches

---

**Version**: 1.0
**Last Updated**: 2025-08-31
