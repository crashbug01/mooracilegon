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
        DB::statement('DROP VIEW IF EXISTS normalisasi');

        DB::statement("
    CREATE VIEW normalisasi AS
    SELECT 
        mk.id_alternatif,
        alt.nama_alternatif,
        mk.id_kriteria,
        k.nama_kriteria,
        mk.nilai,
        ROUND(mk.nilai / SQRT((SELECT SUM(POW(mkeputusan.nilai, 2)) FROM mkeputusan WHERE mkeputusan.id_kriteria = mk.id_kriteria)), 5) AS nilai_ternormalisasi
    FROM 
        mkeputusan mk
    JOIN alternatif alt ON mk.id_alternatif = alt.id_alternatif
    JOIN kriteria k ON mk.id_kriteria = k.id_kriteria
    ORDER BY mk.id_alternatif, mk.id_kriteria
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS normalisasi');
    }
};
