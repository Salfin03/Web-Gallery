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
        if (! Schema::hasColumn('foto', 'DeskripsiFoto')) {
            Schema::table('foto', function (Blueprint $table) {
                $table->text('DeskripsiFoto')->nullable()->after('JudulFoto');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('foto', 'DeskripsiFoto')) {
            Schema::table('foto', function (Blueprint $table) {
                $table->dropColumn('DeskripsiFoto');
            });
        }
    }
};