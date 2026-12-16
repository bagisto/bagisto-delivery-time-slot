<?php

namespace Webkul\DeliveryTimeSlot\Console\Commands;

use Illuminate\Console\Command;
use Webkul\DeliveryTimeSlot\Providers\DeliveryTimeSlotServiceProvider;

class InstallDeliveryTimeSlot extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delivery-time-slot:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install Delivery Time Slot Module';

    /**
     * Install and configure delivery time slot.
     */
    public function handle(): void
    {
        $this->warn('Step 1: Migrating all tables into database (will take a while)...');

        $this->call('migrate', [
            '--path' => dirname(__DIR__, 2).'/Database/Migrations',
            '--realpath' => true,
        ]);

        $this->warn('Step 2: Publishing assets...');

        $this->callSilently('vendor:publish', [
            '--provider' => DeliveryTimeSlotServiceProvider::class,
            '--force' => true,
        ]);

        $this->warn('Step 3: Clearing cached bootstrap files...');

        $this->call('optimize:clear');
    }
}
