<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only untuk SQL view `rangking`.
 */
class tabelRangking extends Model
{
    protected $table = 'rangking';
    protected $primaryKey = 'id_alternatif';
    public $timestamps = false;
    public $incrementing = false;
}
