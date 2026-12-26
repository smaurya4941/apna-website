<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            // Filled for spam only. Such leads are kept apart, so a wrong guess never loses a customer.
            $table->string('spam_reason')->nullable();

            $table->timestamp('team_alerted_at')->nullable();
            $table->timestamp('customer_replied_at')->nullable();
            $table->unsignedTinyInteger('mail_attempts')->default(0);
            // When to try the emails again. Empty: nothing left to send, as for all leads from before this change.
            $table->timestamp('mail_retry_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['mail_retry_at']);
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['spam_reason', 'team_alerted_at', 'customer_replied_at', 'mail_attempts', 'mail_retry_at']);
        });
    }
};
