<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Поля для аватара
            $table->string('avatar')->nullable()->after('email');
            $table->timestamp('avatar_updated_at')->nullable()->after('avatar');
            
            // Поля для кастомизации
            $table->string('bg_color')->default('#ffffff')->after('avatar_updated_at');
            $table->string('text_color')->default('#333333')->after('bg_color');
            $table->string('accent_color')->default('#0d6efd')->after('text_color');
            $table->string('font_family')->default('Arial, sans-serif')->after('accent_color');
            $table->string('border_radius')->default('10px')->after('font_family');
            $table->string('theme_mode')->default('light')->after('border_radius');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'avatar',
                'avatar_updated_at',
                'bg_color',
                'text_color',
                'accent_color',
                'font_family',
                'border_radius',
                'theme_mode'
            ]);
        });
    }
};