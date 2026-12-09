<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mkeputusan', function (Blueprint $table) {
            $table->id('id_matriks');
            $table->unsignedBigInteger('id_alternatif')->nullable();
            $table->unsignedBigInteger('id_kriteria')->nullable();
            $table->float('nilai')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['id_alternatif', 'id_kriteria']);

            $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatif')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria')->onDelete('cascade')->onUpdate('cascade');
        });

        DB::statement('DROP VIEW IF EXISTS tkeputusan');

        DB::statement("
    CREATE VIEW tkeputusan AS
    SELECT 
        m.id_matriks,
        a.nama_alternatif,
        k.nama_kriteria,
        k.sifat,
        m.nilai
    FROM mkeputusan m
    JOIN alternatif a ON m.id_alternatif = a.id_alternatif
    JOIN kriteria k ON m.id_kriteria = k.id_kriteria
    ORDER BY a.nama_alternatif
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS tkeputusan');
        Schema::dropIfExists('mkeputusan');
    }
};
