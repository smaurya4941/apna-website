<?php

namespace App\Console\Commands;

use App\Support\LeadMailer;
use App\Support\MailSetup;
use Illuminate\Console\Command;

class SendLeadEmails extends Command
{
    protected $signature = 'leads:send-emails';

    protected $description = 'Send emails about new enquiries that could not be sent at once';

    public function handle(): int
    {
        if (! MailSetup::ready()) {
            $this->warn(MailSetup::problem());

            return self::SUCCESS;
        }

        // A small number per run, so a slow mail server cannot block the next runs for long.
        LeadMailer::due()->oldest('mail_retry_at')->limit(10)->get()->each(LeadMailer::deliver(...));

        return self::SUCCESS;
    }
}
