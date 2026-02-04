<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Если таблицы verification_codes не существует, создаем ее
        if (!Schema::hasTable('verification_codes')) {
            Schema::create('verification_codes', function (Blueprint $table) {
                $table->id();
                $table->string('email');
                $table->string('code', 6);
                $table->timestamp('expires_at');
                $table->timestamps();
                
                $table->index('email');
            });
        } else {
            // Если таблица существует, добавляем столбец email
            if (!Schema::hasColumn('verification_codes', 'email')) {
                Schema::table('verification_codes', function (Blueprint $table) {
                    $table->string('email')->after('id');
                });
            }
        }
    }

    public function down(): void
    {
        // Удаляем столбец email при откате
        Schema::table('verification_codes', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }
};