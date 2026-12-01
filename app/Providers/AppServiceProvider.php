<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Seul le rôle « Administrateur » gère les comptes utilisateurs
        Gate::define('admin', fn ($user) => $user->id_Role === 1);

        // Compteur de messages non lus affiché dans le menu latéral
        View::composer('admin.layout', function ($view) {
            $view->with('nbNouveaux', Message::where('stat_Msg', 'nouveau')->count());
        });
    }
}
