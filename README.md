# Site vitrine et espace d'administration OPTINOV (Laravel)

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
    php artisan serve          # site : http://localhost:8000  —  administration : http://localhost:8000/admin

Compte de démonstration : admin@optinov.ci / Optinov2025!  (à changer avant toute mise en ligne)

## Site public (http://localhost:8000/)
Reconstruction du site vitrine OPTINOV : les textes reprennent mot pour mot ceux du site d'origine,
avec le même design, sans images ni cadres d'images (seul le logo est conservé).
- Pages fixes : accueil, à propos, services (5), solutions, PROS.CARDS, contact, FAQ, mentions légales,
  politique de confidentialité (vues `resources/views/site/pages`).
- Lues dans la base : réalisations publiées (REALISATION, CLIENT, PORTER, PRESTATION, DECRIRE, ETAPE),
  articles publiés et catégories du blog (ARTICLE, CATEGORIE), clients de la page d'accueil.
- Formulaires (POST /formulaires/{type}) : contact, rappel-rapide, rappel, devis-service, devis-flotte
  -> table MESSAGE (avec son SUJET) ; newsletter -> table ABONNE. Tout arrive dans l'espace d'administration.
- Design : feuille de style et polices d'origine (`public/css/optinov.css`, `public/fonts`), compléments dans `public/css/site.css`, interactions dans `public/js/site.js` (sans dépendance).

## Anciens points d'entrée (toujours actifs)
- POST /api/contact     : nom, email, tel, sujet (id), message  -> table message
- POST /api/newsletter  : email, consentement                  -> table abonne
