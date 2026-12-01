<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';
    protected $primaryKey = 'id_Msg';
    public $timestamps = false;
    protected $guarded = [];

    protected $casts = ['dt_Msg' => 'datetime'];
    public function sujet() { return $this->belongsTo(Sujet::class, 'id_Sujet'); }
    public function responsable() { return $this->belongsTo(Utilisateur::class, 'id_User'); }
}
