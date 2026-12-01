<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Abonne extends Model
{
    protected $table = 'abonne';
    protected $primaryKey = 'id_Abo';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dtInsc_Abo' => 'date'];
    public function lettres() { return $this->belongsToMany(Lettre::class, 'recevoir', 'id_Abo', 'id_Lettre')->withPivot('dtEnvoi_Lettre'); }
}
