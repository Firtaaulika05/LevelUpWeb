<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('missions', 'umkm_name')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->string('umkm_name')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('missions', 'umkm_name')) {
            Schema::table('missions', function (Blueprint $table) {
                $table->dropColumn('umkm_name');
            });
        }
    }
};
