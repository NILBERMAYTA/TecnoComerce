<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_theme_preferences', function (Blueprint $table) {
            $table->string('theme_mode')->default('light')->after('theme_name');
            $table->string('light_theme_name')->nullable()->after('theme_mode');
            $table->string('dark_theme_name')->nullable()->after('light_theme_name');
            $table->boolean('light_custom_enabled')->default(false)->after('custom_enabled');
            $table->boolean('dark_custom_enabled')->default(false)->after('light_custom_enabled');
            $table->json('light_custom_theme')->nullable()->after('custom_theme');
            $table->json('dark_custom_theme')->nullable()->after('light_custom_theme');
            $table->string('light_font_family')->nullable()->after('font_family');
            $table->string('dark_font_family')->nullable()->after('light_font_family');
            $table->string('light_radius_selector')->nullable()->after('radius_selector');
            $table->string('dark_radius_selector')->nullable()->after('light_radius_selector');
            $table->string('light_radius_field')->nullable()->after('radius_field');
            $table->string('dark_radius_field')->nullable()->after('light_radius_field');
            $table->string('light_radius_box')->nullable()->after('radius_box');
            $table->string('dark_radius_box')->nullable()->after('light_radius_box');
        });

        DB::table('user_theme_preferences')->update([
            'light_theme_name' => DB::raw('theme_name'),
            'dark_theme_name' => 'business',
            'light_custom_enabled' => DB::raw('custom_enabled'),
            'light_custom_theme' => DB::raw('custom_theme'),
            'light_font_family' => DB::raw('font_family'),
            'light_radius_selector' => DB::raw('radius_selector'),
            'light_radius_field' => DB::raw('radius_field'),
            'light_radius_box' => DB::raw('radius_box'),
        ]);
    }

    public function down(): void
    {
        Schema::table('user_theme_preferences', function (Blueprint $table) {
            $table->dropColumn([
                'theme_mode',
                'light_theme_name',
                'dark_theme_name',
                'light_custom_enabled',
                'dark_custom_enabled',
                'light_custom_theme',
                'dark_custom_theme',
                'light_font_family',
                'dark_font_family',
                'light_radius_selector',
                'dark_radius_selector',
                'light_radius_field',
                'dark_radius_field',
                'light_radius_box',
                'dark_radius_box',
            ]);
        });
    }
};
