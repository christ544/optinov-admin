<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'client';
    protected $primaryKey = 'id_Cli';
    public $timestamps = false;
    protected $guarded = [];

    public function realisations() { return $this->hasMany(Realisation::class, 'id_Cli'); }
    public function temoignages() { return $this->hasMany(Temoignage::class, 'id_Cli'); }
}
