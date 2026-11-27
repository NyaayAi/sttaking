# Satta King Website - Complete Betting Management System

## 📋 Overview
Complete Satta King website with advanced betting management, sub-admin system, and automated result selection.

## 🚀 NEW Features (Version 2.0)

### **Betting System**
- ✅ 100-number betting grid (00-99) for each city
- ✅ Real-time amount tracking on each number
- ✅ Bet history with timestamps
- ✅ Total amount and bet count per number

### **Sub-Admin Management**
- ✅ Create unlimited sub-admins
- ✅ Assign specific city to each sub-admin
- ✅ Sub-admins can add bets but cannot see total amounts
- ✅ Activate/deactivate sub-admin accounts

### **Smart Result Management**
- ✅ View all bets for all cities at 12 PM or any time
- ✅ Automatic calculation of lowest and highest bet numbers
- ✅ Schedule result release time
- ✅ Instant result release option
- ✅ Update results before release time
- ✅ Auto-release results via cron job

### **Analytics Dashboard**
- ✅ Total bets per city
- ✅ Top 10 lowest bet numbers (recommended)
- ✅ Highest bet numbers (to avoid)
- ✅ Real-time bet tracking

## 📁 File Structure
```
satta-king/
├── index.php                    # Frontend homepage
├── config.php                   # Database configuration
├── get_history.php              # API for historical results
├── style.css                    # Frontend CSS
├── script.js                    # Frontend JavaScript
├── .htaccess                   # Apache configuration
├── database.sql                # Database schema with betting tables
├── cron_release_results.php   # Auto-release cron job
├── admin/
│   ├── index.php               # Admin dashboard
│   ├── login.php               # Admin login page
│   ├── logout.php              # Logout handler
│   ├── register.php            # Admin registration
│   ├── bet_grid.php            # 100-number betting grid
│   ├── manage_subadmins.php    # Sub-admin management
│   ├── manage_results.php      # Result selection & scheduling
│   └── admin-style.css         # Admin panel CSS
└── README.md                   # This file
```

## 💻 Installation Steps for Hostinger

### Step 1: Database Setup
1. Login to **Hostinger Control Panel**
2. Go to **Databases** → **MySQL Databases**
3. Create a new database (e.g., `u123456789_satta`)
4. Create a database user with a strong password
5. Assign the user to the database with all privileges
6. Go to **phpMyAdmin**
7. Select your database
8. Click **Import** tab
9. Upload `database.sql` file
10. Click **Go** to execute

### Step 2: Upload Files
1. Go to **File Manager** in Hostinger
2. Navigate to `public_html` folder
3. Upload all files maintaining the folder structure:
   - All root files (index.php, config.php, etc.)
   - Create `admin` folder and upload admin files
4. Set file permissions to **644** for PHP files
5. Set folder permissions to **755**

### Step 3: Configure Database Connection
1. Edit `config.php` in File Manager
2. Update these lines with your database details:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'u123456789_sattauser');  // Your DB username
define('DB_PASS', 'your_password_here');     // Your DB password
define('DB_NAME', 'u123456789_satta');       // Your DB name
```

### Step 4: Test the Website
1. Visit your domain: `http://yourdomain.com`
2. You should see the homepage with cities
3. Visit admin panel: `http://yourdomain.com/admin/`

### Step 5: Login to Admin Panel
**Default Credentials:**
- Username: `admin`
- Password: `admin123`

**IMPORTANT:** Change the default password immediately!

## 🔐 Change Admin Password

### Method 1: Using phpMyAdmin
1. Go to phpMyAdmin
2. Select your database
3. Click on `admin_users` table
4. Click **Edit** on the admin row
5. For the password field, use this online tool to generate hash:
   - Visit: https://www.browserling.com/tools/bcrypt
   - Enter your new password
   - Copy the bcrypt hash
6. Paste the hash into the password field
7. Click **Go** to save

### Method 2: Using PHP Script
Create a file `change_password.php` in root:
```php
<?php
$new_password = 'your_new_password_here';
$hash = password_hash($new_password, PASSWORD_DEFAULT);
echo "Hash: " . $hash;
// Copy this hash and update in phpMyAdmin
?>
```

## 📱 Admin Panel Features

### 1. Update Today's Results
- Select city from dropdown
- Enter result number
- Set date and time
- Click "Update Result"

### 2. Add New City
- Enter city name (e.g., FARIDABAD)
- Set display order (lower numbers appear first)
- Click "Add City"

### 3. View Today's Results
- See all cities with their current results
- Status indicators (Updated/Pending)

### 4. Manage Cities
- View all cities in a table
- Delete cities (this will also delete all their results)
- Check active/inactive status

## 🛠️ Common Issues & Solutions

### Issue 1: Database Connection Error
**Solution:** 
- Check `config.php` has correct database credentials
- Ensure database user has all privileges
- Verify database exists in phpMyAdmin

### Issue 2: Admin Login Not Working
**Solution:**
- Clear browser cache and cookies
- Check if `admin_users` table exists
- Verify default admin entry exists in database

### Issue 3: Results Not Updating
**Solution:**
- Check database connection
- Ensure city exists in cities table
- Verify date format is correct (YYYY-MM-DD)

### Issue 4: Page Not Found (404)
**Solution:**
- Check if `.htaccess` file is uploaded
- Ensure mod_rewrite is enabled in hosting
- Verify file permissions are correct

## 🔧 Hostinger Specific Settings

### Enable Error Display (for debugging only)
Add to `config.php`:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```
**Remove this in production!**

### Set Timezone
Add to `config.php`:
```php
date_default_timezone_set('Asia/Kolkata');
```

## 📊 Database Tables

### cities
- Stores all game cities with result times

### results
- Stores daily results with scheduling
- `scheduled_release_time` - When to auto-release
- `is_released` - Release status
- `total_bets` - Total bet amount for the day

### admin_users
- Super admins and sub-admins
- `role` - super_admin or sub_admin
- `assigned_city_id` - City assigned to sub-admin

### bets
- Individual bet entries with timestamps
- Tracks who added the bet and when

### bet_summary
- Aggregated bet data per number
- `total_amount` - Sum of all bets on a number
- `bet_count` - Number of times bet was added
- Auto-updated via database trigger

## 🎮 User Guide

### **For Super Admin:**

#### 1. Create Sub-Admins
1. Go to **Manage Sub-Admins**
2. Enter username and password
3. Assign a city
4. Click "Create Sub-Admin"
5. Share credentials with sub-admin

#### 2. View Betting Grids
1. Click on any city in dashboard
2. See all 100 numbers (00-99)
3. View total amounts and bet counts
4. Click any number to add bet
5. See bet history with timestamps

#### 3. Manage Results (Best Time: 12 PM)
1. Go to **Manage Results**
2. Select date
3. View bet analysis for each city:
   - Total bets amount
   - **Lowest bet number** (recommended to select)
   - **Highest bet number** (avoid)
   - Top 10 lowest options
4. Click suggested number or enter manually
5. Set release time
6. **Schedule Result** or **Release Now**

#### 4. Result Selection Strategy
- **Lowest bet** = Less payout, more profit
- **Highest bet** = High payout, loss
- Review all cities before 12 PM
- Set results to release at city-specific times
- Can update result before release time

### **For Sub-Admin:**

1. Login with provided credentials
2. See assigned city only
3. Open betting grid
4. Click numbers to add bets
5. Enter amounts
6. **Cannot see total amounts** (hidden)
7. Can see bet history
8. Cannot access other cities

### **Workflow Example:**

**Morning (10 AM - 12 PM):**
- Sub-admins add bets on their assigned cities
- Amounts accumulate in database

**Noon (12 PM):**
- Super admin opens "Manage Results"
- Reviews all cities
- Sees FARIDABAD has:
  - Number 23: ₹500 (lowest)
  - Number 45: ₹15,000 (highest)
- Selects number 23 (lowest bet)
- Schedules release for 6:30 PM

**Evening (6:30 PM):**
- Cron job auto-releases result
- Number 23 appears on website
- Customers see result

## ⏰ Setup Auto-Release (Cron Job)

### **In Hostinger Control Panel:**

1. Go to **Advanced** → **Cron Jobs**
2. Click **Create Cron Job**
3. Set frequency: **Every minute** or custom: `* * * * *`
4. Command: 
```bash
/usr/bin/php /home/username/public_html/cron_release_results.php
```
5. Replace `/home/username/public_html/` with your actual path
6. Click **Create**

### **Test the Cron Job:**
1. Upload `cron_release_results.php` to root
2. Visit: `http://yourdomain.com/cron_release_results.php` in browser
3. Should see "No results to release" or release confirmation
4. Check `logs/cron_release.log` for execution history

### **How It Works:**
- Runs every minute
- Checks for scheduled results
- Auto-releases if current time >= scheduled time
- Logs all executions

## 🎨 Customization

### Change Colors
Edit `style.css` and `admin-style.css`

### Add More Cities
Use admin panel or:
```sql
INSERT INTO cities (city_name, display_order, result_time) 
VALUES ('NEW CITY', 10, '20:00:00');
```

### Change Default Result Times
```sql
UPDATE cities SET result_time = '21:00:00' WHERE city_name = 'GALI';
```

## 📞 Support

### Common Questions:

**Q: Can sub-admins see total amounts?**
A: No, sub-admins only see "✓ Added" status, not amounts.

**Q: How to select winning number?**
A: Use "Manage Results" page. System shows lowest bet (best for profit).

**Q: Can I change result after scheduling?**
A: Yes, until release time. Go to "Manage Results" and update.

**Q: What if I miss 12 PM?**
A: No problem. Review bets anytime and set results.

**Q: How to add more sub-admins?**
A: Unlimited sub-admins allowed. Create via "Manage Sub-Admins".

**Q: Can one sub-admin manage multiple cities?**
A: No, one city per sub-admin. Create multiple accounts if needed.

For technical issues:
1. Check error logs in Hostinger
2. Verify database connection
3. Test cron job execution
4. Check file permissions

## 🔒 Security Recommendations

1. **Change default admin password**
2. **Use strong sub-admin passwords**
3. **Enable HTTPS** (Hostinger free SSL)
4. **Regular database backups**
5. **Monitor bet_summary table for anomalies**
6. **Review sub-admin activity regularly**
7. **Keep config.php secure**

## ⚖️ Legal Disclaimer

This software is provided for educational purposes. Ensure compliance with local laws regarding online gaming and gambling. The developers are not responsible for any misuse of this software.

## 📝 License

This project is provided as-is for personal use.

---

**Developed for Hostinger PHP/MySQL hosting**
**Version 1.0.0**