<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lettre extends Model
{
    protected $table = 'lettre';
    protected $primaryKey = 'id_Lettre';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dt_Lettre' => 'datetime'];
    public function auteur() { return $this->belongsTo(Utilisateur::class, 'id_User'); }
    public function abonnes() { return $this->belongsToMany(Abonne::class, 'recevoir', 'id_Lettre', 'id_Abo')->withPivot('dtEnvoi_Lettre'); }
}
