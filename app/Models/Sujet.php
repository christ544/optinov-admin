<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sujet extends Model
{
    protected $table = 'sujet';
    protected $primaryKey = 'id_Sujet';
    public $timestamps = false;
    protected $guarded = [];

    public function messages() { return $this->hasMany(Message::class, 'id_Sujet'); }
}
