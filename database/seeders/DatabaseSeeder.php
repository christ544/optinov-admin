<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Jeu de données de démonstration de l'espace d'administration OPTINOV.
 * Compte de test : admin@optinov.ci / Optinov2025!
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ne pas ré-insérer les données si la base est déjà remplie (redémarrage du serveur)
        if (DB::table('utilisateur')->exists()) {
            return;
        }
        DB::table('role')->insert([
            ['lib_Role' => 'Administrateur'], ['lib_Role' => 'Éditeur'], ['lib_Role' => 'Commercial'],
        ]);
        DB::table('utilisateur')->insert([
            ['nom_User' => "N'ZUE", 'pn_User' => 'Alfred', 'email_User' => 'admin@optinov.ci', 'mdp_User' => Hash::make('Optinov2025!'), 'tel_User' => '+225 01 73 73 24 21', 'id_Role' => 1],
            ['nom_User' => 'Koné', 'pn_User' => 'Aïcha', 'email_User' => 'a.kone@optinov.ci', 'mdp_User' => Hash::make('Optinov2025!'), 'tel_User' => '+225 07 48 12 55 03', 'id_Role' => 2],
            ['nom_User' => 'Yao', 'pn_User' => 'Serge', 'email_User' => 's.yao@optinov.ci', 'mdp_User' => Hash::make('Optinov2025!'), 'tel_User' => '+225 05 66 20 41 17', 'id_Role' => 3],
        ]);

        $domaines = [
            'Communication visuelle' => ['Logo & charte graphique', 'Supports print', 'Design éditorial'],
            'Communication digitale' => ['Stratégie éditoriale', 'Community management', 'Campagnes sponsorisées'],
            'Marketing & stratégie' => ['Positionnement', 'Plan de communication', 'Lancement produit'],
            'Performance & automatisation' => ['Chatbot & assistant IA', 'Workflows automatisés', 'Intégrations no-code'],
            'Photo & Vidéo Corporate' => ['Shooting corporate', 'Film institutionnel', 'Motion design'],
        ];
        foreach ($domaines as $dom => $prests) {
            $idDom = DB::table('domaine')->insertGetId(['lib_Dom' => $dom, 'desc_Dom' => null]);
            foreach ($prests as $p) {
                DB::table('prestation')->insert(['lib_Prest' => $p, 'desc_Prest' => null, 'id_Dom' => $idDom, 'id_User' => 1]);
            }
        }
        $idPros = DB::table('prestation')->insertGetId(['lib_Prest' => 'PROS.CARDS — carte de visite digitale', 'desc_Prest' => 'Carte de visite NFC et profil professionnel en ligne.', 'id_Dom' => 2, 'id_User' => 1]);
        DB::table('offre')->insert([
            ['lib_Offre' => 'PROS.CARDS Essentiel', 'desc_Offre' => 'Carte NFC + profil en ligne', 'prix_Offre' => 25000, 'id_Prest' => $idPros],
            ['lib_Offre' => 'PROS.CARDS Pro', 'desc_Offre' => 'Carte NFC personnalisée + statistiques', 'prix_Offre' => 45000, 'id_Prest' => $idPros],
            ['lib_Offre' => 'PROS.CARDS Entreprise', 'desc_Offre' => 'Pack équipe (10 cartes) + tableau de bord', 'prix_Offre' => 350000, 'id_Prest' => $idPros],
        ]);

        foreach (['Voir', 'Imaginer', 'Structurer', 'Implémenter', 'Optimiser', 'Nourrir la croissance'] as $i => $e) {
            DB::table('etape')->insert(['lib_Etape' => $e, 'ord_Etape' => $i + 1]);
        }

        $clients = ['Groupe Ivoire Habitat', 'Pharmacie Les Rosiers', 'Akwaba Logistique', 'Cabinet Kouassi & Associés', 'Fondation Lumière d\'Espoir', 'Restaurant Le Baobab'];
        foreach ($clients as $c) DB::table('client')->insert(['nom_Cli' => $c, 'logo_Cli' => null, 'site_Cli' => null]);

        $reals = [
            ['Refonte de l\'identité visuelle d\'Ivoire Habitat', 1, '2025-09-18', 'publie', [1, 3]],
            ['Campagne de lancement — Pharmacie Les Rosiers', 2, '2025-08-02', 'publie', [6, 9]],
            ['Film institutionnel Akwaba Logistique', 3, '2025-07-14', 'publie', [14]],
            ['Gestion des réseaux sociaux — Restaurant Le Baobab', 6, '2025-10-05', 'brouillon', [4, 5]],
            ['Chatbot WhatsApp du Cabinet Kouassi & Associés', 4, '2025-06-20', 'publie', [10, 11]],
        ];
        foreach ($reals as [$t, $cli, $d, $s, $prests]) {
            $id = DB::table('realisation')->insertGetId(['titre_Real' => $t, 'desc_Real' => 'Accompagnement complet du client selon la méthode V.I.S.I.O.N.', 'img_Real' => null, 'dt_Real' => $d, 'statut_Real' => $s, 'id_Cli' => $cli, 'id_User' => 2]);
            foreach ($prests as $p) DB::table('porter')->insert(['id_Real' => $id, 'id_Prest' => $p]);
            foreach (range(1, 6) as $e) DB::table('decrire')->insert(['id_Real' => $id, 'id_Etape' => $e, 'txt_Etape' => null]);
        }

        foreach (['Communication & branding', 'Marketing digital', 'Intelligence artificielle & automatisation', 'Carte de visite digitale & networking', 'Coulisses & actualités'] as $c) {
            DB::table('categorie')->insert(['lib_Cat' => $c]);
        }
        $arts = [
            ['5 erreurs qui affaiblissent l\'image d\'une PME ivoirienne', 1, '2025-10-02', 'publie'],
            ['Facebook ou TikTok : où investir son budget publicitaire en 2025 ?', 2, '2025-09-21', 'publie'],
            ['Automatiser ses réponses WhatsApp sans perdre le contact humain', 3, '2025-09-08', 'publie'],
            ['Carte de visite NFC : comment ça marche ?', 4, '2025-10-12', 'brouillon'],
            ['OPTINOV fête ses 7 ans', 5, '2025-08-28', 'publie'],
        ];
        foreach ($arts as [$t, $cat, $d, $s]) {
            DB::table('article')->insert(['titre_Art' => $t, 'cont_Art' => 'Contenu de l\'article.', 'img_Art' => null, 'dt_Art' => $d, 'statut_Art' => $s, 'id_Cat' => $cat, 'id_User' => 2]);
        }

        DB::table('temoignage')->insert([
            ['cont_Tem' => 'Une équipe à l\'écoute qui a su traduire notre vision en une identité forte.', 'auteur_Tem' => 'M. Bamba', 'fonct_Tem' => 'Directeur général', 'dt_Tem' => '2025-09-25', 'id_Cli' => 1],
            ['cont_Tem' => 'Notre fréquentation a nettement augmenté après la campagne.', 'auteur_Tem' => 'Dr Aka', 'fonct_Tem' => 'Pharmacienne titulaire', 'dt_Tem' => '2025-08-20', 'id_Cli' => 2],
        ]);

        foreach (['Demande de devis', 'Carte PROS.CARDS', 'Partenariat', 'Audit de communication', 'Autre', 'Question sur un service'] as $s) {
            DB::table('sujet')->insert(['lib_Sujet' => $s]);
        }
        $msgs = [
            ['Koffi Didier', 'didier.koffi@gmail.com', '+225 07 08 45 12 90', 'Bonjour, nous souhaitons refaire le logo et la charte graphique de notre entreprise de BTP. Pouvez-vous nous envoyer un devis ?', '2025-10-14 09:42', 'nouveau', 1, null],
            ['Mariam Traoré', 'm.traore@sotra-events.ci', '+225 05 55 01 23 44', 'Je souhaite commander 12 cartes PROS.CARDS pour mon équipe commerciale.', '2025-10-13 16:05', 'nouveau', 2, null],
            ['Jean-Marc Ehui', 'jm.ehui@outlook.fr', '+225 01 02 33 87 65', 'Nous organisons un salon en décembre et cherchons un partenaire pour la couverture photo et vidéo.', '2025-10-12 11:18', 'en_cours', 3, 3],
            ['Fatou Diallo', 'fatou.diallo@yahoo.fr', '+225 07 77 18 52 06', 'Pouvez-vous réaliser un audit de nos pages Facebook et Instagram ?', '2025-10-10 14:30', 'en_cours', 4, 3],
            ['Hervé N\'Guessan', 'herve.nguessan@gmail.com', '+225 05 46 90 11 28', 'Combien coûte la gestion mensuelle de nos réseaux sociaux ?', '2025-10-08 10:12', 'traite', 1, 3],
            ['Aminata Coulibaly', 'aminata.c@ong-espoir.org', '+225 07 21 64 39 80', 'Notre ONG souhaite produire un film de présentation de nos actions.', '2025-10-05 08:55', 'traite', 1, 2],
            ['Paul Assi', 'paul.assi@gmail.com', null, 'Merci pour la livraison des supports, tout est parfait.', '2025-10-03 17:40', 'archive', 5, 2],
        ];
        foreach ($msgs as [$n, $e, $tel, $c, $d, $st, $suj, $u]) {
            DB::table('message')->insert(['nom_Msg' => $n, 'email_Msg' => $e, 'tel_Msg' => $tel, 'cont_Msg' => $c, 'dt_Msg' => $d, 'stat_Msg' => $st, 'id_Sujet' => $suj, 'id_User' => $u]);
        }

        $emails = ['kouame.eric@gmail.com', 'awa.sangare@yahoo.fr', 'contact@batiplus.ci', 'yves.gnahore@outlook.com', 'n.ouattara@gmail.com', 'direction@kaydan-services.ci',
                   'sylvie.dje@gmail.com', 'marketing@cfao-ci.com', 'b.toure@hotmail.fr', 'info@abidjan-events.ci', 'g.kacou@gmail.com', 'rh@sodeci-partners.ci'];
        $d = Carbon::parse('2025-04-03');
        foreach ($emails as $i => $e) {
            DB::table('abonne')->insert(['email_Abo' => $e, 'dtInsc_Abo' => $d->copy()->addDays($i * 17)->toDateString(), 'statut_Abo' => in_array($i, [4, 8]) ? 'desabonne' : 'actif']);
        }
        $lettres = [
            ['Septembre 2025 — 3 tendances de la communication digitale en Côte d\'Ivoire', '2025-09-30 09:00'],
            ['Août 2025 — Pourquoi votre PME a besoin d\'une charte graphique', '2025-08-29 09:00'],
            ['Juillet 2025 — Découvrez PROS.CARDS, la carte de visite digitale', '2025-07-31 09:00'],
        ];
        foreach ($lettres as [$o, $dt]) {
            $idL = DB::table('lettre')->insertGetId(['objet_Lettre' => $o, 'cont_Lettre' => 'Contenu de la lettre.', 'dt_Lettre' => $dt, 'id_User' => 2]);
            foreach (DB::table('abonne')->where('dtInsc_Abo', '<=', $dt)->pluck('id_Abo') as $a) {
                DB::table('recevoir')->insert(['id_Lettre' => $idL, 'id_Abo' => $a, 'dtEnvoi_Lettre' => $dt]);
            }
        }
    }
}
