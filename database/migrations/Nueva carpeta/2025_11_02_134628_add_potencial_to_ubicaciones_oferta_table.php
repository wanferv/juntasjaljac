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
        Schema::table('gup_o_ubicaciones_oferta', function (Blueprint $table) {
            $table->integer('potencial')->default(0)->after('descripcion')
                  ->comment('Cantidad de ciudadanos potenciales que pueden beneficiarse de esta ubicación');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gup_o_ubicaciones_oferta', function (Blueprint $table) {
            $table->dropColumn('potencial');
        });
    }
};
