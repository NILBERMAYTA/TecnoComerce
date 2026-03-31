<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos_imagenes', function (Blueprint $table) {
            $table->string('disk')->nullable()->after('producto_id');
            $table->string('mime_type')->nullable()->after('nombre_archivo');
            $table->unsignedBigInteger('tamano_bytes')->nullable()->after('mime_type');
            $table->string('extension', 20)->nullable()->after('tamano_bytes');
            $table->string('checksum', 64)->nullable()->after('extension');
        });
    }

    public function down(): void
    {
        Schema::table('productos_imagenes', function (Blueprint $table) {
            $table->dropColumn(['disk', 'mime_type', 'tamano_bytes', 'extension', 'checksum']);
        });
    }
};
