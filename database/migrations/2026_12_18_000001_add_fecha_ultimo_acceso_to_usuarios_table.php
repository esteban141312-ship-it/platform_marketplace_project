<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('usuarios', 'fecha_ultimo_acceso')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->dateTime('fecha_ultimo_acceso')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('usuarios', 'fecha_ultimo_acceso')) {
            Schema::table('usuarios', function (Blueprint $table) {
                $table->dropColumn('fecha_ultimo_acceso');
            });
        }
    }
};
