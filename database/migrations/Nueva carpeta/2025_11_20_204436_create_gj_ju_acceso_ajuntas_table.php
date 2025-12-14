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
        if (!Schema::hasTable('gj_ju_acceso_ajuntas')) {
            Schema::create('gj_ju_acceso_ajuntas', function (Blueprint $table) {
                $table->id();
                $table->integer('id_junta');
                $table->unsignedBigInteger('id_user');
                $table->dateTime('expires_at')->nullable();
                $table->timestamps();

                $table->unique(['id_junta', 'id_user'], 'gj_ju_acceso_ajuntas_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gj_ju_acceso_ajuntas');
    }
};
