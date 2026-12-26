<?php

namespace App\Console\Commands;

use App\Models\Lead;
use Illuminate\Console\Command;

class DeleteOldSpam extends Command
{
    protected $signature = 'leads:delete-old-spam';

    protected $description = 'Delete enquiries that have been in the spam list for '.Lead::SPAM_DAYS.' days, with their files';

    public function handle(): int
    {
        // One by one, so that the files are deleted too.
        $deleted = Lead::query()->spam()->where('updated_at', '<', now()->subDays(Lead::SPAM_DAYS))->get()->each->delete()->count();
        $this->info("Deleted: {$deleted}");

        return self::SUCCESS;
    }
}
