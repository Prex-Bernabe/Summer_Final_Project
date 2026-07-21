# 🔄 How to Reset Your Database (Make It Fresh Again)

## Quick Answer

**Want to remove all bookings and customers but keep your admin account?**

Just run this:
```bash
fresh_database.bat
```
Or this:
```bash
php artisan db:fresh-production
```

---

## Step-by-Step Instructions

### 1️⃣ Choose Your Method

#### Method A: Double-Click Script (EASIEST)
1. Go to your project folder: `C:\Users\Hp\Summer_Final_Project`
2. Double-click: **`fresh_database.bat`**
3. Press `Y` when asked to confirm
4. Done! ✅

#### Method B: Command Line (RECOMMENDED)
1. Open PowerShell/Terminal
2. Navigate to project:
   ```bash
   cd C:\Users\Hp\Summer_Final_Project
   ```
3. Run command:
   ```bash
   php artisan db:fresh-production
   ```
4. Type `yes` when asked to confirm
5. Done! ✅

#### Method C: Force (No Confirmation)
```bash
php artisan db:fresh-production --force
```

---

### 2️⃣ What Happens?

The script will:
1. ❌ Delete all bookings
2. ❌ Delete all users (including test accounts)
3. ❌ Delete all notifications
4. ❌ Delete all contact messages
5. ✅ Keep all categories (Room Amenities, etc.)
6. ✅ Keep all products (services)
7. ✅ Create fresh admin account

---

### 3️⃣ Login After Reset

**Admin Credentials:**
- **Email:** `admin@subohotel.com`
- **Password:** `Admin@12345`

⚠️ **Important:** These are the default credentials. Change them after first login!

---

## 🎯 When to Use This

### ✅ Use This When:
- You want to clean up test bookings
- You're about to do a demo/presentation
- You want to start fresh without losing categories/products
- You're preparing for production deployment

### ❌ Don't Use This When:
- You have real customer bookings you need to keep
- You want to keep user accounts
- You're in production (without backup first!)

---

## 🔧 What If Something Goes Wrong?

### Problem: "Command not found"
**Solution:** Make sure you're in the correct directory
```bash
cd C:\Users\Hp\Summer_Final_Project
```

### Problem: Can't login after reset
**Solution:** Run the admin seeder again
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Problem: Categories are gone
**Solution:** Re-seed everything
```bash
php artisan db:seed
```

---

## 💾 Want to Reset EVERYTHING? (Including Categories/Products)

If you want to completely start over:
```bash
php artisan migrate:fresh --seed
```

⚠️ **Warning:** This deletes EVERYTHING and rebuilds from scratch!

---

## 📊 Verify It Worked

### Check in Database:
```bash
php artisan tinker --execute "echo 'Users: ' . App\Models\User::count();"
# Should show: Users: 1

php artisan tinker --execute "echo 'Bookings: ' . App\Models\SalesSubmission::count();"
# Should show: Bookings: 0
```

### Check in Browser:
1. Visit: http://localhost:8000/login
2. Login with admin credentials
3. Check dashboard - should show 0 bookings

---

## 🎓 Pro Tips

1. **Backup First (If Needed):**
   ```bash
   mysqldump -u root Summer_Final > backup_before_reset.sql
   ```

2. **Clear Browser Cache:**
   After reset, press `Ctrl + Shift + Delete` in browser to clear cookies/cache

3. **Restart Dev Server:**
   ```bash
   # Stop with Ctrl+C, then restart:
   php artisan serve
   ```

---

## 📚 Related Documentation

- **Full Guide:** [DATABASE_RESET_GUIDE.md](DATABASE_RESET_GUIDE.md)
- **Quick Reference:** [RESET_DATABASE_QUICK.txt](RESET_DATABASE_QUICK.txt)
- **Command Source:** `app/Console/Commands/FreshDatabase.php`

---

## ✅ Summary

```bash
# To reset database (remove bookings/users, keep categories/products):
php artisan db:fresh-production

# To reset EVERYTHING:
php artisan migrate:fresh --seed

# Admin login after reset:
Email: admin@subohotel.com
Password: Admin@12345
```

**That's it! Your database is now fresh and ready to go! 🎉**
