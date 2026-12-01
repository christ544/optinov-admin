<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categorie';
    protected $primaryKey = 'id_Cat';
    public $timestamps = false;
    protected $guarded = [];

    public function articles() { return $this->hasMany(Article::class, 'id_Cat'); }
}
