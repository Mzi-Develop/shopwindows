<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telegram_users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('telegram_id')->nullable();
            $table->string('telegram_username')->nullable();
            $table->string('telegram_first_name')->nullable();
            $table->string('telegram_last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('verification_code')->nullable();
            $table->timestamp('code_expires_at')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
            
            $table->index('telegram_id');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_users');
    }
};