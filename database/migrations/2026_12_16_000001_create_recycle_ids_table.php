<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('recycle_ids')) {
            return;
        }

        Schema::create('recycle_ids', function (Blueprint $table) {
            $table->id();
            $table->string('memberid', 30)->index();
            $table->unsignedInteger('total_ids')->default(62);
            $table->unsignedInteger('created_count')->default(0);
            $table->json('slave_ids')->nullable();
            $table->string('status', 30)->default('Processing')->index();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recycle_ids');
    }
};

