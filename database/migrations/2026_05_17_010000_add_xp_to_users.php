<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'xp')) {
                $table->unsignedInteger('xp')->default(0)->after('role');
            }
        });

        DB::table('users')->select('id')->orderBy('id')->chunkById(100, function ($users) {
            foreach ($users as $user) {
                $xp = DB::table('mission_submissions')
                    ->join('missions', 'mission_submissions.mission_id', '=', 'missions.id')
                    ->where('mission_submissions.user_id', $user->id)
                    ->where('mission_submissions.status', 'approved')
                    ->sum('missions.points');

                DB::table('users')->where('id', $user->id)->update(['xp' => (int) $xp]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'xp')) {
                $table->dropColumn('xp');
            }
        });
    }
};
