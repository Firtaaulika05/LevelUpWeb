<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'nib')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('nib', 'users_nib_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'nib')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_nib_unique');
            });
        }
    }
};
