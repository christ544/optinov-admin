<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Temoignage extends Model
{
    protected $table = 'temoignage';
    protected $primaryKey = 'id_Tem';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dt_Tem' => 'date'];
    public function client() { return $this->belongsTo(Client::class, 'id_Cli'); }
}
