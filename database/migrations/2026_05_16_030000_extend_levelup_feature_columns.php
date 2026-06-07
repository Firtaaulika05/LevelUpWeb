<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mission_submissions', function (Blueprint $table) {
            if (! Schema::hasColumn('mission_submissions', 'project_url')) {
                $table->string('project_url')->nullable()->after('attachment_url');
            }
            if (! Schema::hasColumn('mission_submissions', 'notes')) {
                $table->text('notes')->nullable()->after('project_url');
            }
            if (! Schema::hasColumn('mission_submissions', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('submitted_at');
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('score');
            }
        });

        Schema::table('missions', function (Blueprint $table) {
            if (! Schema::hasColumn('missions', 'complexity_level')) {
                $table->string('complexity_level')->default('basic')->after('difficulty');
            }
            if (! Schema::hasColumn('missions', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            if (! Schema::hasColumn('missions', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('rejection_reason');
            }
        });
    }

    public function down(): void
    {
        Schema::table('mission_submissions', function (Blueprint $table) {
            foreach (['completed_at', 'notes', 'project_url'] as $column) {
                if (Schema::hasColumn('mission_submissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'rating')) {
                $table->dropColumn('rating');
            }
        });

        Schema::table('missions', function (Blueprint $table) {
            foreach (['approved_at', 'rejection_reason', 'complexity_level'] as $column) {
                if (Schema::hasColumn('missions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
