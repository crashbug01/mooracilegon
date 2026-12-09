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
        DB::statement('DROP VIEW IF EXISTS optimasi');

        DB::statement("
    CREATE VIEW optimasi AS
    SELECT 
        vn.id_alternatif,
        vn.nama_alternatif,
        vn.id_kriteria,
        vn.nama_kriteria,
        vn.nilai_ternormalisasi,
        k.bobot,
        ROUND(vn.nilai_ternormalisasi * k.bobot, 5) AS nilai_teroptimasi
    FROM 
        normalisasi vn
    JOIN kriteria k ON vn.id_kriteria = k.id_kriteria
    ORDER BY vn.id_alternatif, vn.id_kriteria
");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS optimasi');
    }
};
