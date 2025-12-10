<?php

namespace App\Console\Commands;

use App\Models\Membership;
use Illuminate\Console\Command;

class UpdateMembershipStatuses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'memberships:update-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'تحديث حالات الاشتراكات بناءً على تاريخ الانتهاء';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('بدء تحديث حالات الاشتراكات...');

        $memberships = Membership::all();
        $updated = 0;

        foreach ($memberships as $membership) {
            $oldStatus = $membership->status;
            $membership->updateStatus();
            $membership->save();

            if ($oldStatus !== $membership->status) {
                $updated++;
                $this->line("تم تحديث الاشتراك #{$membership->id} من {$oldStatus} إلى {$membership->status}");
            }
        }

        $this->info("تم تحديث {$updated} اشتراك من إجمالي {$memberships->count()}");

        return Command::SUCCESS;
    }
}
