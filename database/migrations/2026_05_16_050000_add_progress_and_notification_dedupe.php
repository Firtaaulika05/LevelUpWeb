<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mission_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('mission_submissions', 'progress_percent')) {
                $table->unsignedTinyInteger('progress_percent')->default(0)->after('notes');
            }
            if (! Schema::hasColumn('mission_submissions', 'progress_note')) {
                $table->text('progress_note')->nullable()->after('progress_percent');
            }
            if (! Schema::hasColumn('mission_submissions', 'progress_updated_at')) {
                $table->timestamp('progress_updated_at')->nullable()->after('progress_note');
            }
            if (! Schema::hasColumn('mission_submissions', 'attachment_name')) {
                $table->string('attachment_name')->nullable()->after('attachment_url');
            }
        });

        Schema::table('notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('notifications', 'dedupe_key')) {
                $table->string('dedupe_key', 64)->nullable()->after('data')->unique();
            }
        });
    }

    public function down(): void
    {
        Schema::table('mission_submissions', function (Blueprint $table) {
            foreach (['attachment_name', 'progress_updated_at', 'progress_note', 'progress_percent'] as $column) {
                if (Schema::hasColumn('mission_submissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('notifications', function (Blueprint $table) {
            if (Schema::hasColumn('notifications', 'dedupe_key')) {
                $table->dropUnique(['dedupe_key']);
                $table->dropColumn('dedupe_key');
            }
        });
    }
};
