<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('member_details')) {
            return;
        }

        if (!Schema::hasColumn('member_details', 'member_type')) {
            Schema::table('member_details', function (Blueprint $table) {
                $table->string('member_type', 50)->default('Master')->after('placementid');
            });
        }

        DB::table('member_details')
            ->whereNull('member_type')
            ->orWhere('member_type', '')
            ->update(['member_type' => 'Master']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('member_details') && Schema::hasColumn('member_details', 'member_type')) {
            Schema::table('member_details', function (Blueprint $table) {
                $table->dropColumn('member_type');
            });
        }
    }
};
