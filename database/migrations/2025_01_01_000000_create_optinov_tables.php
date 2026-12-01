<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Création des 18 tables du MPD de l'application OPTINOV
 * (traduction directe du MLDR du mémoire).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('role', function (Blueprint $t) {
            $t->increments('id_Role');
            $t->string('lib_Role', 30);
        });

        Schema::create('utilisateur', function (Blueprint $t) {
            $t->increments('id_User');
            $t->string('nom_User', 50);
            $t->string('pn_User', 80);
            $t->string('email_User', 100)->unique();
            $t->string('mdp_User', 255);
            $t->string('tel_User', 20)->nullable();
            $t->unsignedInteger('id_Role');
            $t->foreign('id_Role')->references('id_Role')->on('role');
        });

        Schema::create('domaine', function (Blueprint $t) {
            $t->increments('id_Dom');
            $t->string('lib_Dom', 50);
            $t->text('desc_Dom')->nullable();
        });

        Schema::create('prestation', function (Blueprint $t) {
            $t->increments('id_Prest');
            $t->string('lib_Prest', 80);
            $t->text('desc_Prest')->nullable();
            $t->string('img_Prest', 150)->nullable();
            $t->unsignedInteger('id_Dom');
            $t->unsignedInteger('id_User');
            $t->foreign('id_Dom')->references('id_Dom')->on('domaine');
            $t->foreign('id_User')->references('id_User')->on('utilisateur');
        });

        Schema::create('offre', function (Blueprint $t) {
            $t->increments('id_Offre');
            $t->string('lib_Offre', 80);
            $t->text('desc_Offre')->nullable();
            $t->decimal('prix_Offre', 12, 0)->nullable();
            $t->unsignedInteger('id_Prest');
            $t->foreign('id_Prest')->references('id_Prest')->on('prestation');
        });

        Schema::create('client', function (Blueprint $t) {
            $t->increments('id_Cli');
            $t->string('nom_Cli', 80);
            $t->string('logo_Cli', 150)->nullable();
            $t->string('site_Cli', 150)->nullable();
        });

        Schema::create('realisation', function (Blueprint $t) {
            $t->increments('id_Real');
            $t->string('titre_Real', 120);
            $t->text('desc_Real')->nullable();
            $t->string('img_Real', 150)->nullable();
            $t->date('dt_Real');
            $t->string('statut_Real', 20)->default('brouillon');
            $t->unsignedInteger('id_Cli');
            $t->unsignedInteger('id_User');
            $t->foreign('id_Cli')->references('id_Cli')->on('client');
            $t->foreign('id_User')->references('id_User')->on('utilisateur');
        });

        Schema::create('etape', function (Blueprint $t) {
            $t->increments('id_Etape');
            $t->string('lib_Etape', 50);
            $t->unsignedTinyInteger('ord_Etape');
        });

        Schema::create('categorie', function (Blueprint $t) {
            $t->increments('id_Cat');
            $t->string('lib_Cat', 50);
        });

        Schema::create('article', function (Blueprint $t) {
            $t->increments('id_Art');
            $t->string('titre_Art', 150);
            $t->longText('cont_Art');
            $t->string('img_Art', 150)->nullable();
            $t->date('dt_Art');
            $t->string('statut_Art', 20)->default('brouillon');
            $t->unsignedInteger('id_Cat');
            $t->unsignedInteger('id_User');
            $t->foreign('id_Cat')->references('id_Cat')->on('categorie');
            $t->foreign('id_User')->references('id_User')->on('utilisateur');
        });

        Schema::create('temoignage', function (Blueprint $t) {
            $t->increments('id_Tem');
            $t->text('cont_Tem');
            $t->string('auteur_Tem', 80);
            $t->string('fonct_Tem', 80)->nullable();
            $t->date('dt_Tem');
            $t->unsignedInteger('id_Cli');
            $t->foreign('id_Cli')->references('id_Cli')->on('client');
        });

        Schema::create('sujet', function (Blueprint $t) {
            $t->increments('id_Sujet');
            $t->string('lib_Sujet', 60);
        });

        Schema::create('message', function (Blueprint $t) {
            $t->increments('id_Msg');
            $t->string('nom_Msg', 80);
            $t->string('email_Msg', 100);
            $t->string('tel_Msg', 20)->nullable();
            $t->text('cont_Msg');
            $t->dateTime('dt_Msg');
            $t->string('stat_Msg', 20)->default('nouveau');
            $t->unsignedInteger('id_Sujet');
            $t->unsignedInteger('id_User')->nullable();
            $t->foreign('id_Sujet')->references('id_Sujet')->on('sujet');
            $t->foreign('id_User')->references('id_User')->on('utilisateur');
        });

        Schema::create('lettre', function (Blueprint $t) {
            $t->increments('id_Lettre');
            $t->string('objet_Lettre', 150);
            $t->longText('cont_Lettre');
            $t->dateTime('dt_Lettre');
            $t->unsignedInteger('id_User');
            $t->foreign('id_User')->references('id_User')->on('utilisateur');
        });

        Schema::create('abonne', function (Blueprint $t) {
            $t->increments('id_Abo');
            $t->string('email_Abo', 100)->unique();
            $t->date('dtInsc_Abo');
            $t->string('statut_Abo', 20)->default('actif');
        });

        Schema::create('porter', function (Blueprint $t) {
            $t->unsignedInteger('id_Real');
            $t->unsignedInteger('id_Prest');
            $t->primary(['id_Real', 'id_Prest']);
            $t->foreign('id_Real')->references('id_Real')->on('realisation')->cascadeOnDelete();
            $t->foreign('id_Prest')->references('id_Prest')->on('prestation');
        });

        Schema::create('decrire', function (Blueprint $t) {
            $t->unsignedInteger('id_Real');
            $t->unsignedInteger('id_Etape');
            $t->text('txt_Etape')->nullable();
            $t->primary(['id_Real', 'id_Etape']);
            $t->foreign('id_Real')->references('id_Real')->on('realisation')->cascadeOnDelete();
            $t->foreign('id_Etape')->references('id_Etape')->on('etape');
        });

        Schema::create('recevoir', function (Blueprint $t) {
            $t->unsignedInteger('id_Lettre');
            $t->unsignedInteger('id_Abo');
            $t->dateTime('dtEnvoi_Lettre');
            $t->primary(['id_Lettre', 'id_Abo']);
            $t->foreign('id_Lettre')->references('id_Lettre')->on('lettre')->cascadeOnDelete();
            $t->foreign('id_Abo')->references('id_Abo')->on('abonne')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['recevoir','decrire','porter','abonne','lettre','message','sujet','temoignage','article',
                  'categorie','etape','realisation','client','offre','prestation','domaine','utilisateur','role'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
