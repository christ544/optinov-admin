<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etape extends Model
{
    protected $table = 'etape';
    protected $primaryKey = 'id_Etape';
    public $timestamps = false;
    protected $guarded = [];

}
