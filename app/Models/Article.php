<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'article';
    protected $primaryKey = 'id_Art';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dt_Art' => 'date'];
    public function categorie() { return $this->belongsTo(Categorie::class, 'id_Cat'); }
    public function auteur() { return $this->belongsTo(Utilisateur::class, 'id_User'); }
}
