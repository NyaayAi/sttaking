# 🚀 Satta King - Quick Start Guide

## ⚡ 5-Minute Setup

### Step 1: Upload Files (2 min)
1. Upload ALL files to `public_html/` maintaining folder structure
2. Ensure `admin/` folder is created with all PHP files

### Step 2: Database Setup (2 min)
1. Hostinger → Databases → phpMyAdmin
2. Import `database.sql`
3. Edit `config.php` with database credentials

### Step 3: First Login (1 min)
1. Visit: `yourdomain.com/admin/`
2. Login: `admin` / `admin123`
3. **Immediately change password!**

---

## 🎯 Complete Workflow

### **SUPER ADMIN WORKFLOW:**

#### Morning Setup (One-time)
1. **Create Sub-Admins**
   - Go to "Manage Sub-Admins"
   - Create sub-admin for each city
   - Example: `faridabad_admin` for FARIDABAD city
   - Share credentials with team members

#### Daily Operations (10 AM - 12 PM)
2. **Sub-admins Add Bets**
   - Each sub-admin logs in
   - Opens their betting grid
   - Clicks numbers and adds amounts
   - Example: Click "23" → Enter ₹500 → Submit

#### Result Selection (12 PM)
3. **Review All Bets**
   - Go to "Manage Results"
   - See complete analysis:
     ```
     FARIDABAD:
     Total Bets: ₹45,000
     Lowest: 23 (₹500) ← SELECT THIS
     Highest: 67 (₹12,000) ← AVOID THIS
     ```

4. **Set Results**
   - Click on lowest bet number OR top 10 suggestions
   - Set release time (e.g., 6:30 PM)
   - Click "Schedule Result"
   - Repeat for all cities

#### Monitoring
5. **Check Scheduled Releases**
   - Go to "Check Scheduled Releases"
   - See all pending results
   - Auto-refreshes every 60 seconds
   - Ensure cron job is working

#### Evening (Automatic)
6. **Results Auto-Release**
   - Cron job releases at scheduled time
   - Results appear on website
   - Customers see winning numbers

---

### **SUB-ADMIN WORKFLOW:**

1. **Login** with provided credentials
2. **See Your City** only (e.g., FARIDABAD)
3. **Open Betting Grid** (100 numbers: 00-99)
4. **Add Bets**:
   - Click any number (e.g., 45)
   - Enter amount (e.g., ₹1,000)
   - Click "Add Bet"
   - See "✓ Added" (no total visible)
5. **Repeat** for all customer bets
6. **Done** - Super admin handles result selection

---

## 📋 Daily Checklist

### For Super Admin:
- [ ] Check sub-admin activity (morning)
- [ ] Review bet grids at 12 PM
- [ ] Select lowest bet numbers for all cities
- [ ] Schedule release times
- [ ] Verify scheduled releases
- [ ] Monitor auto-release (evening)
- [ ] Check tomorrow's setup

### For Sub-Admin:
- [ ] Login to assigned city
- [ ] Add all customer bets
- [ ] Verify entries in bet history
- [ ] Report any issues to super admin

---

## 🔧 Setup Cron Job (IMPORTANT!)

**In Hostinger Control Panel:**

1. **Go to:** Advanced → Cron Jobs
2. **Click:** Create Cron Job
3. **Type:** Custom
4. **Minute:** `*`
5. **Hour:** `*`
6. **Day:** `*`
7. **Month:** `*`
8. **Weekday:** `*`
9. **Command:**
```bash
/usr/bin/php /home/u123456789/public_html/cron_release_results.php
```
*(Replace path with your actual path)*

10. **Click:** Create

**Test It:**
- Visit: `yourdomain.com/cron_release_results.php`
- Should see: "No results to release at this time"
- Check logs: `logs/cron_release.log`

---

## 💡 Pro Tips

### Result Selection Strategy
✅ **ALWAYS select lowest bet numbers** = Maximum profit
❌ **NEVER select highest bet numbers** = Big payout loss

### Security Best Practices
1. Change default admin password immediately
2. Use strong passwords for sub-admins
3. Enable SSL (Hostinger free)
4. Regular database backups
5. Monitor bet patterns for anomalies

### Time Management
- **10 AM - 12 PM:** Bet collection window
- **12 PM:** Result selection time
- **12 PM - 6 PM:** Scheduled but not released
- **6 PM onwards:** Results auto-release

### Common Numbers Strategy
If you see:
```
Number 45: ₹15,000 (500 bets)
Number 23: ₹800 (10 bets)
Number 67: ₹12,000 (300 bets)
```
**Select: 23** (lowest bet, lowest payout)

---

## 🆘 Troubleshooting

### Results not auto-releasing?
1. Check cron job is active
2. Visit `cron_release_results.php` manually
3. Check `logs/cron_release.log`
4. Verify scheduled times are future times

### Sub-admin can see amounts?
- Check database: `role` should be `sub_admin`
- Re-login required after role change

### Can't add bets?
1. Check city assignment for sub-admin
2. Verify date selector is correct
3. Clear browser cache

### Database connection error?
1. Check `config.php` credentials
2. Verify database exists in phpMyAdmin
3. Check database user permissions

---

## 📞 Support Checklist

Before asking for help:
- [ ] Checked error logs (Hostinger control panel)
- [ ] Tested database connection
- [ ] Verified all files uploaded correctly
- [ ] Checked file permissions (644 for PHP)
- [ ] Cleared browser cache
- [ ] Tested in different browser

---

## 🎊 You're Ready!

Your complete betting management system is now operational:
- ✅ Sub-admins can add bets
- ✅ Super admin can select winning numbers
- ✅ Results auto-release at scheduled times
- ✅ Complete analytics and tracking
- ✅ Full audit trail with timestamps

**Start by creating your first sub-admin and testing the workflow!**

---

**Version 2.0** | Complete Betting Management System