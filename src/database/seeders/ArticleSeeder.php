<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $publishedArticles = [
            [
                'title' => 'Bien démarrer une carrière de développeur Laravel',
                'slug' => 'bien-demarrer-une-carriere-laravel',
                'author_name' => 'Sara El Amrani',
                'category' => 'Conseils Carrière',
                'tags' => ['Laravel', 'Carrière', 'PHP'],
                'content' => "Commencez par maîtriser solidement les bases de PHP orienté objet avant de multiplier les packages.\n\nConstruisez deux ou trois projets concrets complets : routage nommé, migrations MySQL, modèles Eloquent, validation et tests PHPUnit. Un dépôt GitHub propre avec un README clair fait souvent la différence lors d'un entretien technique.\n\nEnfin, documentez vos choix d'architecture avec des ADR courts afin de montrer que vous comprenez le pourquoi de chaque décision.",
                'days_ago' => 2,
            ],
            [
                'title' => 'Pourquoi séparer les contrôleurs et les services sous Laravel',
                'slug' => 'separer-controleurs-et-services-laravel',
                'author_name' => 'Youssef Benali',
                'category' => 'Architecture & Bonnes Pratiques',
                'tags' => ['Architecture', 'MVC', 'Service'],
                'content' => "Un contrôleur mince se contente de recevoir la requête HTTP, d'appeler un service métier et de retourner la vue ou la réponse adaptée.\n\nEn plaçant les requêtes Eloquent et les règles de visibilité dans `ArticleService`, le code devient beaucoup plus lisible et directement testable avec un test unitaire PHPUnit.\n\nCette organisation facilite aussi l'ajout futur des filtres par catégorie, de la recherche dynamique et de l'API Sanctum sans dupliquer la logique.",
                'days_ago' => 5,
            ],
            [
                'title' => 'Réussir son premier entretien technique à Tanger',
                'slug' => 'reussir-son-premier-entretien-technique-tanger',
                'author_name' => 'Karim Haddad',
                'category' => 'Insertion Professionnelle',
                'tags' => ['Entretien', 'Emploi', 'Soft Skills'],
                'content' => "Préparez une présentation concise de votre projet phare : problème utilisateur, architecture retenue, difficulté rencontrée et solution apportée.\n\nPendant le test technique, expliquez votre raisonnement à voix haute et privilégiez une solution simple et fonctionnelle avant d'optimiser.\n\nN'oubliez pas de poser des questions sur l'équipe, la revue de code et les pratiques de tests de l'entreprise.",
                'days_ago' => 8,
            ],
            [
                'title' => 'Comprendre les scopes Eloquent et le filtrage par statut',
                'slug' => 'comprendre-scopes-eloquent-filtrage-statut',
                'author_name' => 'Amina Tazi',
                'category' => 'Tutoriels Laravel',
                'tags' => ['Eloquent', 'MySQL', 'Laravel'],
                'content' => "Les scopes locaux permettent d'encapsuler une contrainte SQL récurrente directement sur le modèle Eloquent.\n\nAvec `scopePublished()`, nous garantissons en un seul endroit que seuls les articles au statut `publie` et possédant une date `published_at` s'affichent côté public.\n\nRésultat : aucun risque d'oublier un `where()` sur une route et de fuiter un brouillon vers les lecteurs.",
                'days_ago' => 11,
            ],
            [
                'title' => 'Construire un portfolio GitHub qui attire les recruteurs',
                'slug' => 'construire-portfolio-github-recruteurs',
                'author_name' => 'Mehdi Chraibi',
                'category' => 'Conseils Carrière',
                'tags' => ['GitHub', 'Portfolio', 'Scrum'],
                'content' => "Épinglez vos meilleurs dépôts et rédigez pour chacun une présentation structurée : contexte, stack technique, captures d'écran et étapes d'installation.\n\nDes commits réguliers et explicites reliés à des Issues montrent que vous savez travailler selon une méthode professionnelle.\n\nPrivilégiez la qualité et la lisibilité plutôt que la quantité de projets inachevés.",
                'days_ago' => 14,
            ],
            [
                'title' => 'Écrire ses premiers tests Feature avec RefreshDatabase',
                'slug' => 'premiers-tests-feature-refresh-database',
                'author_name' => 'Salma Idrissi',
                'category' => 'Tutoriels Laravel',
                'tags' => ['PHPUnit', 'Tests', 'Qualité'],
                'content' => "Les tests Feature vérifient le parcours réel de l'utilisateur : requête HTTP, contrôleur, service, base de données et rendu Blade.\n\nLe trait `RefreshDatabase` remet automatiquement la base de test dans un état propre entre chaque test, à condition de configurer une base dédiée comme `blog_laureats_test`.\n\nCouvrez systématiquement le cas nominal (`200`) et les cas interdits ou inexistants (`404`).",
                'days_ago' => 18,
            ],
            [
                'title' => 'Trouver un stage PFE efficace dès le premier semestre',
                'slug' => 'trouver-stage-pfe-efficace',
                'author_name' => 'Hamza Mansouri',
                'category' => 'Insertion Professionnelle',
                'tags' => ['Stage', 'PFE', 'Réseau'],
                'content' => "N'attendez pas la dernière semaine pour envoyer vos candidatures. Identifiez les entreprises locales qui utilisent votre stack et préparez un CV d'une page ciblé.\n\nUn message personnalisé accompagné d'un lien vers un projet en ligne obtient nettement plus de réponses qu'une candidature générique.\n\nSollicitez aussi les lauréats de votre école pour obtenir des retours d'expérience concrets.",
                'days_ago' => 22,
            ],
            [
                'title' => 'Structurer ses gabarits Blade avec un layout maître',
                'slug' => 'structurer-gabarits-blade-layout-maitre',
                'author_name' => 'Nadia Berrada',
                'category' => 'Tutoriels Laravel',
                'tags' => ['Blade', 'Tailwind', 'UI'],
                'content' => "Un layout maître (`layouts/app.blade.php`) évite de dupliquer la barre de navigation, le pied de page et le chargement Vite dans chaque vue.\n\nCombinez `@extends`, `@section`, `@yield` et les directives `@forelse` / `@empty` pour obtenir des pages lisibles qui gèrent proprement les états vides.\n\nPensez toujours Mobile First avant d'adapter la grille aux grands écrans.",
                'days_ago' => 26,
            ],
            [
                'title' => 'Rédiger un ADR simple pour garder trace de ses choix',
                'slug' => 'rediger-adr-simple-choix-techniques',
                'author_name' => 'Oussama Filali',
                'category' => 'Architecture & Bonnes Pratiques',
                'tags' => ['ADR', 'Documentation', 'Architecture'],
                'content' => "Un Architecture Decision Record (ADR) tient en une seule page : contexte, options étudiées, décision retenue et conséquences.\n\nSix mois plus tard, ou lors d'une revue de sprint, toute l'équipe retrouve immédiatement pourquoi une architecture a été choisie.\n\nGardez le format court, factuel et versionné directement dans le dossier `docs/architecture/`.",
                'days_ago' => 30,
            ],
        ];

        foreach ($publishedArticles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'author_name' => $data['author_name'],
                    'category' => $data['category'],
                    'tags' => $data['tags'],
                    'content' => $data['content'],
                    'status' => Article::STATUS_PUBLISHED,
                    'published_at' => now()->subDays($data['days_ago']),
                ]
            );
        }

        $nonPublishedArticles = [
            [
                'title' => 'Brouillon privé : retour sur mon premier projet mobile',
                'slug' => 'brouillon-prive-premier-projet',
                'author_name' => 'Youssef Benali',
                'category' => 'Conseils Carrière',
                'tags' => ['Brouillon'],
                'content' => 'Cet article est encore en cours de rédaction et ne doit jamais être affiché publiquement.',
                'status' => Article::STATUS_DRAFT,
            ],
            [
                'title' => 'Article en attente de validation éditoriale',
                'slug' => 'article-en-attente-validation',
                'author_name' => 'Amina Tazi',
                'category' => 'Tutoriels Laravel',
                'tags' => ['Modération'],
                'content' => 'Cet article attend la relecture de la modération avant toute publication.',
                'status' => Article::STATUS_PENDING,
            ],
            [
                'title' => 'Ancien guide archivé : préparer sa soutenance 2024',
                'slug' => 'ancien-guide-archive-soutenance',
                'author_name' => 'Karim Haddad',
                'category' => 'Insertion Professionnelle',
                'tags' => ['Archive'],
                'content' => 'Cet article a été archivé et ne doit plus être accessible publiquement.',
                'status' => Article::STATUS_ARCHIVED,
            ],
        ];

        foreach ($nonPublishedArticles as $data) {
            Article::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'author_name' => $data['author_name'],
                    'category' => $data['category'],
                    'tags' => $data['tags'],
                    'content' => $data['content'],
                    'status' => $data['status'],
                    'published_at' => null,
                ]
            );
        }
    }
}
