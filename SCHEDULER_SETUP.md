# Laravel Scheduler Setup Guide

## Automated Email Reminders

The system includes three automated email reminder commands:

1. **Pending Booking Reminders** (Admin) - Runs daily at 9:00 AM
   - Reminds admins about bookings pending for more than 24 hours
   
2. **Check-in Reminders** (Customers) - Runs daily at 10:00 AM
   - Sends reminders to customers 24 hours before their check-in date
   
3. **Thank You Emails** (Customers) - Runs daily at 11:00 AM
   - Sends thank you emails after customer check-out

## How to Run the Scheduler

### Option 1: Manual Testing (Development)

Test individual commands manually:

```bash
# Test pending booking reminders
php artisan bookings:remind-pending

# Test check-in reminders
php artisan bookings:remind-checkin

# Test thank you emails
php artisan bookings:send-thankyou
```

### Option 2: Run Scheduler Manually (Development)

Run all scheduled tasks once:

```bash
php artisan schedule:run
```

### Option 3: Windows Task Scheduler (Production)

For automatic execution on Windows, set up a scheduled task:

1. Open **Task Scheduler** (search in Start menu)
2. Click **Create Basic Task**
3. Name: `Laravel Scheduler - SUBO Hotel`
4. Trigger: **Daily** at a specific time (e.g., 8:00 AM)
5. Action: **Start a program**
6. Program/script: `C:\php\php.exe` (adjust to your PHP path)
7. Add arguments: `artisan schedule:run`
8. Start in: `C:\Users\Hp\Summer_Final_Project` (your project root)
9. Check "Run whether user is logged on or not"
10. Click **Finish**

**Important:** The task should run every minute for best results. To do this:
- After creating the task, right-click it and select **Properties**
- Go to **Triggers** tab, double-click the trigger
- Under **Advanced settings**, check **Repeat task every** and select **5 minutes** or **1 minute**
- Set duration to **Indefinitely**
- Click **OK**

### Option 4: Keep Artisan Running (Development)

For local development, you can run:

```bash
php artisan schedule:work
```

This will run the scheduler every minute automatically (press Ctrl+C to stop).

## Email Configuration

Make sure your `.env` file has the correct email settings:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=johnprexbernabe8@gmail.com
MAIL_PASSWORD=gvazphhuhqwzcczk
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=johnprexbernabe8@gmail.com
MAIL_FROM_NAME="SUBO Hotel"
QUEUE_CONNECTION=sync
```

## Verifying Scheduler Works

To see what tasks are scheduled:

```bash
php artisan schedule:list
```

To test if the scheduler runs correctly:

```bash
php artisan schedule:test
```

## Customizing Schedule Times

Edit `bootstrap/app.php` to change when tasks run:

```php
->withSchedule(function (Schedule $schedule): void {
    $schedule->command('bookings:remind-pending')->dailyAt('09:00');
    $schedule->command('bookings:remind-checkin')->dailyAt('10:00');
    $schedule->command('bookings:send-thankyou')->dailyAt('11:00');
})
```

Available schedule options:
- `->daily()` - Run at midnight
- `->dailyAt('13:00')` - Run at specific time
- `->hourly()` - Run every hour
- `->everyMinute()` - Run every minute
- `->weekdays()` - Run Monday to Friday
- `->mondays()` - Run on Mondays
- `->cron('0 * * * *')` - Custom cron expression

## Troubleshooting

1. **Emails not sending:** Check `.env` mail configuration
2. **Commands not running:** Verify PHP path in Task Scheduler
3. **No bookings found:** Check database has test data
4. **Permission errors:** Run Task Scheduler as Administrator

## Monitoring

Check Laravel logs for scheduler execution:
```
storage/logs/laravel.log
```

You can also add email notifications when scheduled tasks fail by adding to your commands:
```php
->onFailure(function () {
    // Send notification
})
```
