<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_theme_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('theme_name')->default('tecnova');
            $table->boolean('custom_enabled')->default(false);
            $table->json('custom_theme')->nullable();
            $table->string('font_family')->nullable();
            $table->string('radius_selector')->nullable();
            $table->string('radius_field')->nullable();
            $table->string('radius_box')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_theme_preferences');
    }
};
