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
        DB::statement('DROP VIEW IF EXISTS rangking');

        DB::statement("
    CREATE VIEW rangking AS
    SELECT 
        sub.id_alternatif,
        sub.nama_alternatif,
        sub.nilai_preferensi,
        DENSE_RANK() OVER (ORDER BY sub.nilai_preferensi DESC) AS ranking
    FROM (
        SELECT 
            v.id_alternatif,
            v.nama_alternatif,
            ROUND(
                SUM(CASE WHEN k.sifat = 'benefit' THEN v.nilai_ternormalisasi * k.bobot ELSE 0 END) -
                SUM(CASE WHEN k.sifat = 'cost' THEN v.nilai_ternormalisasi * k.bobot ELSE 0 END),
            5) AS nilai_preferensi
        FROM normalisasi v
        JOIN kriteria k ON v.id_kriteria = k.id_kriteria
        GROUP BY v.id_alternatif, v.nama_alternatif
    ) sub
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS rangking');
    }
};
