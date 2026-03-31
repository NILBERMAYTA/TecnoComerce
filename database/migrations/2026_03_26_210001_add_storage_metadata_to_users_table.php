<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('foto_perfil_disk')->nullable();
            $table->string('foto_perfil_nombre_original')->nullable();
            $table->string('foto_perfil_mime_type')->nullable();
            $table->unsignedBigInteger('foto_perfil_tamano_bytes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'foto_perfil_disk',
                'foto_perfil_nombre_original',
                'foto_perfil_mime_type',
                'foto_perfil_tamano_bytes',
            ]);
        });
    }
};
