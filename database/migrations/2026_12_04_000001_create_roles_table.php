<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles')) {
            return;
        }

        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_roles');
            $table->string('nombre', 30)->unique();
            $table->boolean('estado')->default(true);
        });
    }

    public function down(): void
    {
        // The 2026_11_27 migration owns this table.
    }
};
