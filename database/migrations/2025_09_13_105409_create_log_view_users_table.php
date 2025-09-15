<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('log_view_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('file_id')
                ->constrained('files')
                ->onDelete('cascade');
            $table->foreignId('stage_id')
                ->constrained('stages')
                ->onDelete('cascade');
            $table->integer('time_user_view')->default(0);
            $table->integer('last_time_view')->default(0);
            $table->tinyInteger('end_video')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_view_users');
    }
};
