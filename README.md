# Espace d'administration OPTINOV (Laravel)

Back-office du site vitrine OPTINOV : connexion, tableau de bord, réalisations (méthode V.I.S.I.O.N.),
articles du blog, messages de contact, abonnés et lettre d'information, prestations, clients,
témoignages et utilisateurs. La base reprend les 18 tables du MPD du mémoire.

## Installation
    composer install
    cp .env.example .env && php artisan key:generate
    # MySQL : renseigner DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, DB_PASSWORD dans .env
    # (ou garder SQLite : touch database/database.sqlite)
    php artisan migrate --seed
    php artisan storage:link
    php artisan serve          # puis ouvrir http://localhost:8000/admin

Compte de démonstration : admin@optinov.ci / Optinov2025!  (à changer avant toute mise en ligne)

## Formulaires du site public
- POST /api/contact     : nom, email, tel, sujet (id), message  -> table message
- POST /api/newsletter  : email, consentement                  -> table abonne
