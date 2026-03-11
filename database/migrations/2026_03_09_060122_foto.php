<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (! Schema::hasTable('foto')) {
            Schema::create('foto', function (Blueprint $table) use ($driver) {
                $table->id();
                $table->string('FotoID');
                $table->text('JudulFoto');
                $table->date('TangggalUnggah');
                $table->string('LokasiFile');
                $table->unsignedBigInteger('UserID');
                $table->unsignedBigInteger('AlbumID');

                if ($driver !== 'mysql') {
                    $table->foreign('UserID')->references('id')->on('users');
                    $table->foreign('AlbumID')->references('id')->on('album');
                }
            });
        }

        if ($driver === 'mysql') {
            $this->addMysqlForeignKeyIfMissing('foto', 'foto_userid_foreign', 'UserID', 'users');
            $this->addMysqlForeignKeyIfMissing('foto', 'foto_albumid_foreign', 'AlbumID', 'album');
        }
    }

    private function addMysqlForeignKeyIfMissing(string $tableName, string $constraintName, string $columnName, string $referencesTable): void
    {
        if (! Schema::hasTable($tableName) || ! Schema::hasTable($referencesTable)) {
            return;
        }

        $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $tableName)
            ->where('CONSTRAINT_NAME', $constraintName)
            ->exists();

        if (! $exists) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName, $constraintName, $referencesTable) {
                $table->foreign($columnName, $constraintName)->references('id')->on($referencesTable);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto');
    }
};
