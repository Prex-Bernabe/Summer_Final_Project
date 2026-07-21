# Database Reset Guide - Fresh Start

## 🎯 Purpose
This guide helps you reset your database to a fresh state, removing all test bookings and customer data while preserving your categories and products.

---

## 🚀 Quick Start (3 Options)

### Option 1: Using the Script (RECOMMENDED - Windows)
```bash
fresh_database.bat
```

### Option 2: Using the Script (RECOMMENDED - Linux/Mac)
```bash
chmod +x fresh_database.sh
./fresh_database.sh
```

### Option 3: Using Artisan Command Directly
```bash
php artisan db:fresh-production
```

---

## 📋 What Gets Deleted

✅ **Deleted:**
- All bookings (`sales_submissions`)
- All booking files (`submission_files`)
- All users (including test accounts)
- All notifications
- All contact messages
- All sessions

❌ **Preserved:**
- Categories (Room Amenities, Dining & Beverages, etc.)
- Products (Services and amenities)
- Database structure (all tables remain)

---

## 🔄 What Happens Step-by-Step

1. **Confirmation Prompt** - Asks "Are you sure?"
2. **Delete Bookings** - Removes all sales submissions and files
3. **Delete Users** - Removes all user accounts
4. **Clear Notifications** - Removes all notification records
5. **Clear Messages** - Removes contact form submissions
6. **Clear Sessions** - Logs out everyone
7. **Clear Cache** - Removes cached data
8. **Restore Admin** - Creates fresh admin account

---

## 🔑 Admin Credentials After Reset

After running the reset, you can login with:

```
Email: admin@subohotel.com
Password: Admin@12345
```

**⚠️ IMPORTANT:** Change this password after first login in production!

---

## 💻 Manual Method (If Scripts Don't Work)

If the scripts fail, you can manually run SQL commands:

### Step 1: Delete Data
```sql
DELETE FROM submission_files;
DELETE FROM sales_submissions;
DELETE FROM users;
DELETE FROM notifications;
DELETE FROM contact_messages;
DELETE FROM sessions;
```

### Step 2: Restore Admin
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Step 3: Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 🛡️ Safety Features

### Confirmation Required
The command will ask for confirmation before proceeding:
```
⚠️  WARNING: This will DELETE all bookings, users, and customer data!
Categories and Products will be preserved.

Are you sure you want to continue? (yes/no)
```

### Force Flag (Skip Confirmation)
For automation or when you're sure:
```bash
php artisan db:fresh-production --force
```

---

## 📊 Example Output

```
🔄 Starting database fresh process...

📦 Deleting all bookings and submission files...
   ✓ Bookings cleared

👥 Deleting all users...
   ✓ Users cleared

🔔 Clearing notifications...
   ✓ Notifications cleared

✉️  Clearing contact messages...
   ✓ Contact messages cleared

🔐 Clearing sessions...
   ✓ Sessions cleared

🗑️  Clearing caches...
   ✓ Cache cleared

👨‍💼 Restoring admin account...
   ✓ Admin account restored

✅ Database fresh completed successfully!

📊 Summary:
   • All bookings: DELETED
   • All users: DELETED
   • All notifications: DELETED
   • Categories: PRESERVED
   • Products: PRESERVED
   • Admin account: RESTORED

🔑 Admin Login Credentials:
   Email: admin@subohotel.com
   Password: Admin@12345
```

---

## 🔧 Troubleshooting

### Error: "Command not found"
**Solution:** Make sure you're in the project root directory
```bash
cd C:\Users\Hp\Summer_Final_Project
```

### Error: "Table doesn't exist"
**Solution:** Run migrations first
```bash
php artisan migrate
```

### Error: "Access denied"
**Solution:** Check database connection in `.env` file

### Admin Login Not Working
**Solution:** Re-run the admin seeder
```bash
php artisan db:seed --class=AdminUserSeeder
```

---

## 🎯 Use Cases

### Before Demo/Presentation
Clean up test data before showing to clients:
```bash
fresh_database.bat
```

### After Testing Period
Remove all test bookings and users:
```bash
php artisan db:fresh-production
```

### Fresh Development Environment
Start with clean data for new features:
```bash
php artisan db:fresh-production --force
```

---

## ⚠️ Important Warnings

1. **Backup First:** This operation is irreversible. Make a backup if needed:
   ```bash
   mysqldump -u root Summer_Final > backup.sql
   ```

2. **Production Use:** Be extremely careful in production. Consider creating a backup script first.

3. **Categories/Products:** If you want to reset categories and products too, use:
   ```bash
   php artisan migrate:fresh --seed
   ```
   ⚠️ This will reset EVERYTHING including categories and products!

---

## 🔄 Alternative: Full Database Reset

If you want to completely reset everything (including categories and products):

```bash
php artisan migrate:fresh --seed
```

This will:
- Drop all tables
- Recreate all tables
- Seed categories
- Seed products
- Create admin account

**Warning:** This is more destructive than `db:fresh-production`!

---

## 📝 Files Created

- `app/Console/Commands/FreshDatabase.php` - The artisan command
- `fresh_database.bat` - Windows script
- `fresh_database.sh` - Linux/Mac script
- `DATABASE_RESET_GUIDE.md` - This guide

---

## ✅ Verification Steps

After running the reset:

1. **Check Database:**
   ```bash
   php artisan tinker --execute "echo 'Users: ' . App\Models\User::count();"
   php artisan tinker --execute "echo 'Bookings: ' . App\Models\SalesSubmission::count();"
   ```
   Expected: Users: 1 (admin only), Bookings: 0

2. **Test Login:**
   - Visit: http://localhost:8000/login
   - Email: admin@subohotel.com
   - Password: Admin@12345
   - Should login successfully

3. **Check Admin Dashboard:**
   - Visit: http://localhost:8000/dashboard
   - Should show 0 bookings, 1 user

---

## 🎓 Best Practices

1. **Regular Backups:** Before major testing, backup your database
2. **Environment-Specific:** Use this on development/staging, not production without backup
3. **Document Changes:** Note when you reset database for team awareness
4. **Test After Reset:** Verify admin login and basic functionality works

---

**Status:** ✅ Ready to use  
**Version:** 1.0  
**Last Updated:** July 16, 2026
