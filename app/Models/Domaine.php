<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domaine extends Model
{
    protected $table = 'domaine';
    protected $primaryKey = 'id_Dom';
    public $timestamps = false;
    protected $guarded = [];

    public function prestations() { return $this->hasMany(Prestation::class, 'id_Dom'); }
}
