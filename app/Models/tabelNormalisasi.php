<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only untuk SQL view `normalisasi`.
 */
class tabelNormalisasi extends Model
{
    protected $table = 'normalisasi';
    protected $primaryKey = 'id_alternatif';
    public $timestamps = false;
    public $incrementing = false;
}
