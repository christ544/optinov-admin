<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $table = 'offre';
    protected $primaryKey = 'id_Offre';
    public $timestamps = false;
    protected $guarded = [];

    public function prestation() { return $this->belongsTo(Prestation::class, 'id_Prest'); }
}
