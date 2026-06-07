<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'nib')) {
                $table->string('nib', 20)->nullable()->after('xp');
            }

            if (! Schema::hasColumn('users', 'province')) {
                $table->string('province')->nullable()->after('nib');
            }

            if (! Schema::hasColumn('users', 'city')) {
                $table->string('city')->nullable()->after('province');
            }

            if (! Schema::hasColumn('users', 'district')) {
                $table->string('district')->nullable()->after('city');
            }

            if (! Schema::hasColumn('users', 'status_verification')) {
                $table->string('status_verification')->default('pending')->after('district');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['status_verification', 'district', 'city', 'province', 'nib'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
