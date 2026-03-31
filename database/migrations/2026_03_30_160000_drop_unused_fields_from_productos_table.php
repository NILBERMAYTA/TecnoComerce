<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = array_values(array_filter([
            Schema::hasColumn('productos', 'modelo') ? 'modelo' : null,
            Schema::hasColumn('productos', 'unidad_medida') ? 'unidad_medida' : null,
            Schema::hasColumn('productos', 'tiene_garantia') ? 'tiene_garantia' : null,
            Schema::hasColumn('productos', 'meses_garantia') ? 'meses_garantia' : null,
        ]));

        if ($columns === []) {
            return;
        }

        Schema::table('productos', function (Blueprint $table) use ($columns) {
            $table->dropColumn($columns);
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            if (! Schema::hasColumn('productos', 'modelo')) {
                $table->string('modelo')->nullable()->after('marca_id');
            }

            if (! Schema::hasColumn('productos', 'unidad_medida')) {
                $table->string('unidad_medida')->default('unidad')->after('color');
            }

            if (! Schema::hasColumn('productos', 'tiene_garantia')) {
                $table->boolean('tiene_garantia')->default(false)->after('requiere_imei');
            }

            if (! Schema::hasColumn('productos', 'meses_garantia')) {
                $table->integer('meses_garantia')->nullable()->after('tiene_garantia');
            }
        });
    }
};
