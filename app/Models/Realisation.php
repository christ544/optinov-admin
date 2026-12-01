<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Realisation extends Model
{
    protected $table = 'realisation';
    protected $primaryKey = 'id_Real';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dt_Real' => 'date'];
    public function client() { return $this->belongsTo(Client::class, 'id_Cli'); }
    public function auteur() { return $this->belongsTo(Utilisateur::class, 'id_User'); }
    public function prestations() { return $this->belongsToMany(Prestation::class, 'porter', 'id_Real', 'id_Prest'); }
    public function etapes() { return $this->belongsToMany(Etape::class, 'decrire', 'id_Real', 'id_Etape')->withPivot('txt_Etape'); }
}
