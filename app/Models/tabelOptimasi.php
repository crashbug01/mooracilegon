<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only untuk SQL view `optimasi`.
 */
class tabelOptimasi extends Model
{
    protected $table = 'optimasi';
    protected $primaryKey = 'id_alternatif';
    public $timestamps = false;
    public $incrementing = false;
}
