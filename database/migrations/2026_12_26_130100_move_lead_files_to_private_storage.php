<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Files from customers were in the public folder, where anyone with the address could open them. */
return new class extends Migration
{
    public function up(): void
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');

        // Safe to run again after a stop: files that were already moved are skipped.
        DB::table('lead_files')->orderBy('id')->each(function (object $file) use ($public, $private) {
            if (! $public->exists($file->file_path)) {
                return;
            }

            $stream = $public->readStream($file->file_path);
            $written = $stream && $private->writeStream($file->file_path, $stream);

            if (is_resource($stream)) {
                fclose($stream);
            }

            if (! $written || $private->size($file->file_path) !== $public->size($file->file_path)) {
                throw new RuntimeException("Could not move {$file->file_path} to private storage. Check the free space and the rights of storage/app/private, then run the migration again.");
            }

            $public->delete($file->file_path);
        });
    }

    /** The files stay private: publishing customer files again is never wanted. */
    public function down(): void {}
};
