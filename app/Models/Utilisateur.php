<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_User';
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = ['mdp_User'];
    protected $authPasswordName = 'mdp_User';
    protected $rememberTokenName = '';

    public function getAuthPassword() { return $this->mdp_User; }
    public function role() { return $this->belongsTo(Role::class, 'id_Role'); }
    public function getNomCompletAttribute() { return $this->pn_User.' '.$this->nom_User; }
    public function getInitialesAttribute() { return mb_substr($this->pn_User, 0, 1).mb_substr($this->nom_User, 0, 1); }
}
