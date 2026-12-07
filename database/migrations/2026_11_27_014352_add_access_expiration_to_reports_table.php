<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->timestamp('access_expires_at')->nullable()->after('created_at');
            $table->timestamp('access_revoked_at')->nullable()->after('access_expires_at');
        });

        DB::table('reports')->update([
            'access_expires_at' => DB::raw('DATE_ADD(NOW(), INTERVAL 7 DAY)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['access_expires_at', 'access_revoked_at']);
        });
    }
};