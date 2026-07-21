<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class FreshDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:fresh-production {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset database to fresh state: Remove all bookings and users, keep categories/products, restore admin account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Safety check
        if (!$this->option('force')) {
            $this->warn('⚠️  WARNING: This will DELETE all bookings, users, and customer data!');
            $this->warn('Categories and Products will be preserved.');
            $this->newLine();
            
            if (!$this->confirm('Are you sure you want to continue?')) {
                $this->info('Operation cancelled.');

                return 0;
            }
        }

        $this->info('🔄 Starting database fresh process...');
        $this->newLine();

        try {
            // Step 1: Delete all bookings and related data
            $this->info('📦 Deleting all bookings and submission files...');
            DB::table('submission_files')->delete();
            DB::table('sales_submissions')->delete();
            $this->line('   ✓ Bookings cleared');

            // Step 2: Delete all users
            $this->info('👥 Deleting all users...');
            DB::table('users')->delete();
            $this->line('   ✓ Users cleared');

            // Step 3: Clear notifications
            $this->info('🔔 Clearing notifications...');
            DB::table('notifications')->delete();
            $this->line('   ✓ Notifications cleared');

            // Step 4: Clear contact messages
            $this->info('✉️  Clearing contact messages...');
            if (DB::getSchemaBuilder()->hasTable('contact_messages')) {
                DB::table('contact_messages')->delete();
                $this->line('   ✓ Contact messages cleared');
            }

            // Step 5: Clear sessions
            $this->info('🔐 Clearing sessions...');
            if (DB::getSchemaBuilder()->hasTable('sessions')) {
                DB::table('sessions')->delete();
            }
            $this->line('   ✓ Sessions cleared');

            // Step 6: Clear cache and temporary files
            $this->info('🗑️  Clearing caches...');
            Artisan::call('cache:clear');
            $this->line('   ✓ Cache cleared');

            // Step 7: Restore admin account
            $this->info('👨‍💼 Restoring admin account...');
            Artisan::call('db:seed', ['--class' => 'AdminUserSeeder', '--force' => true]);
            $this->line('   ✓ Admin account restored');

            $this->newLine();
            $this->info('✅ Database fresh completed successfully!');
            $this->newLine();

            $this->line('📊 Summary:');
            $this->line('   • All bookings: DELETED');
            $this->line('   • All users: DELETED');
            $this->line('   • All notifications: DELETED');
            $this->line('   • Categories: PRESERVED');
            $this->line('   • Products: PRESERVED');
            $this->line('   • Admin account: RESTORED');
            $this->newLine();

            $this->info('🔑 Admin Login Credentials:');
            $this->line('   Email: admin@subohotel.com');
            $this->line('   Password: Admin@12345');
            $this->newLine();

            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Error during database fresh: '.$e->getMessage());

            return 1;
        }
    }
}
