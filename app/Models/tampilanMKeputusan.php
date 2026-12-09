<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model read-only untuk SQL view `tkeputusan`.
 */
class tampilanMKeputusan extends Model
{
    protected $table = 'tkeputusan';
    protected $primaryKey = 'id_matriks';
    public $timestamps = false;
    public $incrementing = false;
}
