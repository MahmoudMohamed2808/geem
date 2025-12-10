<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class UpdateSubscriptionStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update all subscription statuses based on their end dates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating subscription statuses...');

        // Get all subscriptions that are not cancelled
        $subscriptions = Subscription::where('status', '!=', 'cancelled')->get();

        $updated = 0;
        $expired = 0;
        $expiringSoon = 0;

        foreach ($subscriptions as $subscription) {
            $oldStatus = $subscription->status;
            
            // Update status based on dates
            $subscription->updateStatus();
            
            // Only save if status changed
            if ($subscription->isDirty('status')) {
                $subscription->saveQuietly(); // Save without triggering observers
                $updated++;

                if ($subscription->status->value === 'expired') {
                    $expired++;
                } elseif ($subscription->status->value === 'expiring_soon') {
                    $expiringSoon++;
                }

                $this->line(sprintf(
                    'Subscription #%d: %s → %s',
                    $subscription->id,
                    $oldStatus->getLabel(),
                    $subscription->status->getLabel()
                ));
            }
        }

        $this->newLine();
        $this->info("✓ Updated {$updated} subscriptions");
        $this->info("  - {$expired} marked as expired");
        $this->info("  - {$expiringSoon} marked as expiring soon");

        return Command::SUCCESS;
    }
}
