# FlowX Platform - Quick Start Guide

## What's Been Created

Your FlowX platform now has a complete PHP backend with:
- ✅ User authentication (login/registration)
- ✅ Money transfer between networks
- ✅ Airtime purchase system
- ✅ Data bundle purchase system
- ✅ Transaction tracking and history
- ✅ Account balance management
- ✅ Secure database with user sessions

## Getting Started in 5 Minutes

### Step 1: Set Up Database
1. Make sure MySQL/MariaDB is running
2. Open your browser
3. Go to: `http://localhost/My Project/db_setup.php`
4. Wait for success message
5. The database and all tables will be created automatically

### Step 2: Update Database Credentials (If Needed)
Edit `config.php` and update these values if your MySQL setup is different:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'flowx_db');
```

### Step 3: Access the Application
- **Homepage**: `http://localhost/My Project/main.html`
- **Login/Register**: `http://localhost/My Project/login.php`

### Step 4: Create Your First Account
1. Click "Get Started" or go to login.php
2. Click "Sign up"
3. Fill in the registration form
4. Click "Sign Up" button
5. Login with your new credentials

### Step 5: Test Features
Once logged in, you can:
- Go to **Transfer** page to transfer money between networks
- Go to **Bundles** page to purchase data bundles
- Go to **Airtime** page to buy airtime
- View all your transactions in the account

## File Structure

### PHP Backend Files (Database & Logic)
- **config.php** - Database connection settings
- **db_setup.php** - Creates database and tables
- **auth.php** - Handles login/registration
- **transfers.php** - Money transfer processing
- **airtime.php** - Airtime purchase handling
- **bundles_process.php** - Bundle purchase handling
- **transactions.php** - Transaction history & analytics

### HTML Frontend Files (User Interface)
- **login.php** - Login & registration page
- **main.html** - Homepage
- **transfer.html** - Money transfer interface
- **bundles.html** - Data bundles shopping
- **airtime.html** - Airtime purchase
- **support.html** - Support page
- **track.html** - Transaction tracking
- **success.html** - Success confirmation page

### Styling Files
- **styles.css** - Main stylesheet
- **transfer.css** - Transfer page styles
- **bundles.css** - Bundles page styles
- **airtime.css** - Airtime page styles
- **support.css** - Support page styles
- **success.css** - Success page styles
- **track.css** - Track page styles

## Key Features

### 1. User Authentication
- Secure registration with email validation
- Login with username or email
- Password encryption using bcrypt
- Session-based authentication
- Automatic logout after 1 hour of inactivity

### 2. Money Transfer
- Transfer between MTN MoMo and Orange Money
- Real-time balance checking
- Transaction fee calculation
- Unique reference numbers for tracking
- Transaction history

### 3. Airtime Purchase
- Buy airtime on MTN, Orange, or Camtel
- Multiple denomination options
- Instant delivery
- Purchase history

### 4. Data Bundles
- Browse available bundles
- Filter by network and category
- Purchase confirmation
- Bundle details (volume, validity)
- Purchase history

### 5. Transaction Management
- View all transactions
- Filter by transaction type
- Search by reference number
- Account balance display
- Transaction statistics

## Database Overview

### Users Table
Stores all user information including:
- Username, email, password
- Phone number, full name
- Account balance
- Account type (personal/business)
- Account status (active/suspended)

### Transactions Table
Records every transaction:
- Transfer, airtime, or bundle purchase
- Sender and receiver networks
- Amount and recipient details
- Status (pending/completed/failed)
- Unique reference number
- Timestamp

### Bundles Table
Available data bundles:
- Network (MTN/Orange)
- Bundle details (name, volume, validity)
- Price
- Category (month/week/day/deal)

### Airtime Table
Available airtime options:
- Network
- Denomination
- Price

## API Endpoints Summary

All endpoints use POST method and return JSON:

```
POST /auth.php - Login/Register/Logout
POST /transfers.php - Money transfers and history
POST /airtime.php - Airtime purchase
POST /bundles_process.php - Bundle browsing and purchase
POST /transactions.php - Transaction management
```

## Security Features

✅ Password hashing with bcrypt
✅ SQL injection prevention
✅ Session-based authentication
✅ Automatic session timeout
✅ Input validation
✅ User status verification
✅ Database constraints

## Troubleshooting

### "Database Connection Failed"
- Check MySQL is running
- Verify credentials in config.php
- Try creating database manually first

### "Login not working"
- Clear browser cookies
- Check registration was successful
- Verify database tables were created

### "Transactions not saving"
- Check database connection
- Verify user is logged in
- Check user balance is sufficient

### "Forms not submitting"
- Check browser console for errors (F12)
- Verify PHP files are in correct location
- Check PHP is running on your server

## Next Steps

1. **Customize Data**: Add bundles and airtime options to database
2. **Add Payments**: Integrate with payment gateway
3. **Email Notifications**: Add confirmation emails
4. **Admin Panel**: Create admin dashboard for management
5. **Mobile App**: Build mobile version with APIs

## Testing Credentials

After setup, test with:
- **Username**: test
- **Email**: test@example.com
- **Password**: password123

(Create these through registration first)

## Important Notes

- ⚠️ This is a development setup. For production:
  - Use HTTPS/SSL
  - Add payment gateway integration
  - Implement 2FA
  - Set up regular backups
  - Use environment variables for credentials
  - Add rate limiting
  - Implement comprehensive logging

## Support

For issues or questions:
1. Check README.md for detailed documentation
2. Check browser console for error messages
3. Check PHP error logs
4. Verify database integrity

---

**You're all set! Your FlowX platform is ready to use! 🚀**

Start at: `http://localhost/My Project/login.php`
