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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Основные поля отзыва
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->tinyInteger('rating')->default(5);
            $table->boolean('is_approved')->default(false);
            
            // Поле для родительского отзыва (для веток ответов)
            $table->foreignId('parent_id')->nullable()->constrained('reviews')->onDelete('cascade');
            
            // Поля для лайков и дизлайков (храним прямо в таблице)
            $table->json('likes')->nullable()->comment('Список ID пользователей, которые поставили лайк');
            $table->json('dislikes')->nullable()->comment('Список ID пользователей, которые поставили дизлайк');
            
            // Статистика (для быстрого доступа без подсчета JSON)
            $table->integer('likes_count')->default(0);
            $table->integer('dislikes_count')->default(0);
            
            $table->timestamps();
            
            // Индексы для оптимизации
            $table->index('user_id');
            $table->index('is_approved');
            $table->index('parent_id');
            $table->index('rating');
            $table->index('created_at');
            $table->index('likes_count');
            $table->index('dislikes_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};