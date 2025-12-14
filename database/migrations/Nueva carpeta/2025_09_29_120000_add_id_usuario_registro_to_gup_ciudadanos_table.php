<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('gup_ciudadanos') && !Schema::hasColumn('gup_ciudadanos','id_usuario_registro')) {
            Schema::table('gup_ciudadanos', function (Blueprint $table) {
                $table->unsignedBigInteger('id_usuario_registro')->nullable()->after('id_estado_ciudadano');
                $table->index('id_usuario_registro');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gup_ciudadanos') && Schema::hasColumn('gup_ciudadanos','id_usuario_registro')) {
            Schema::table('gup_ciudadanos', function (Blueprint $table) {
                $table->dropIndex(['id_usuario_registro']);
                $table->dropColumn('id_usuario_registro');
            });
        }
    }
};
