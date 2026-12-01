<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestation extends Model
{
    protected $table = 'prestation';
    protected $primaryKey = 'id_Prest';
    public $timestamps = false;
    protected $guarded = [];

    public function domaine() { return $this->belongsTo(Domaine::class, 'id_Dom'); }
    public function offres() { return $this->hasMany(Offre::class, 'id_Prest'); }
    public function realisations() { return $this->belongsToMany(Realisation::class, 'porter', 'id_Prest', 'id_Real'); }
}
