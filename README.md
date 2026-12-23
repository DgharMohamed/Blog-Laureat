# Blog des Lauréats - Projet d'Imitation Niveau 3

## 1. Description du projet
Blog des Lauréats est une application web conçue pour la communauté de Solicode Tanger.
Elle permet aux lauréats de publier des articles professionnels et aux apprenants de consulter ces retours d'expérience.

---

## 2. Contexte et Objectifs

### Contexte général
- **Établissement** : Solicode Tanger.
- **Promotion** : Développement Mobile - 2026/2027.
- **Formateur référent** : ES-SARRAJ Fouad.

### Démarche pédagogique : Méthode par imitation
Ce projet s'appuie sur la méthode par imitation pour guider l'apprenant pas à pas de A à Z :
- **Tutoriels** : Guides complets détaillant les étapes et les résultats attendus.
- **UA-Lab** : Laboratoires d'apprentissage guidés pour maîtriser les bases théoriques et pratiques.
- **Lab** : Recherche autonome d'une solution technique validée par le formateur.
- **Veille technologique** : Découverte et intégration de nouveaux outils ou composants.
- **Tâches** : Actions pratiques d'ingénierie et d'organisation Scrum.

### Composants pédagogiques (Approche Par Compétences - APC)
- **Domaine de compétence** : Regroupement thématique des compétences du référentiel.
- **Unité d'apprentissage (UA)** :
  - **UA-Tuto** : Unité basée sur des tutoriels pas-à-pas.
  - **UA-Lab** : Unité pratique guidée par le formateur.
  - **UA-tâche** : Unité regroupant les tâches récurrentes de gestion Scrum à chaque sprint.

---

## 3. Stack technique et Architecture
- **Outils principaux** : PHP, Laravel, MySQL, Tailwind CSS, Preline UI, Alpine.js et PHPUnit.
- **Framework Backend** : Laravel 13 (PHP).
- **Architecture logicielle** : Architecture 3-tiers / MVC (Contrôleur mince -> Classe Service).
- **Frontend & Vues** : Gabarits Blade responsives, HTML5, CSS3/Tailwind, Preline UI et Alpine.js.
- **Base de données** : MySQL.
- **Tests** : PHPUnit.
- **Modélisation** : Diagramme de contexte et cas d'utilisation avec Mermaid.
- **Gestion de versions & Outils** : Git et GitHub CLI (`gh`).
- **Intelligence Artificielle & Automatisation** : Agent Antigravity / Agent Copilot (Skills natifs et règles Always-On).
- **Documentation et Présentations** : Markdown standard et Marp.

---

## 4. Équipe
- **L'apprenant** : réalisation du projet dans le cadre de sa formation.
- **Le formateur** : accompagnement de l'apprenant et rôle de **Product Owner**.

---

## 5. Organisation des dossiers
- [.agents/](./.agents/) : Configuration native de l'Agent IA (règles permanentes et skills outillés avec leurs missions).
- [docs/](./docs/) : Documentation libre, recherches et veilles technologiques personnelles.
- [issues/](./issues/) : Gestion et suivi des tâches et user stories du projet.
- [tutoriels/](./tutoriels/) : Restitution des tutoriels et ateliers pratiques organisés par domaine.
- [presentations/](./presentations/) : Diaporamas Marp du projet et des restitutions de sprints.
- [rapport/](./rapport/) : Rapport modulaire du projet, chapitres et script de compilation Node.js.
- [sprints/](./sprints/) : Planification Scrum des sprints et suivi de la branche active.

---

## 6. Méthodologie de développement
Le projet intègre les meilleures pratiques de l'ingénierie logicielle :
- **Agile / Scrum** : Découpage par sprints, réunions quotidiennes et revues de sprint.
- **Processus 2TUP** : Séparation claire entre la branche fonctionnelle et la branche technique.
- **Design Thinking** : Conception centrée sur les besoins réels des utilisateurs.
- **Modélisation UML** : Schémas de cas d'utilisation, diagrammes de classes et de séquences.

---

## 7. Démarrage rapide

### Prérequis
- Git installé sur votre machine.
- GitHub CLI (`gh`) configuré et authentifié.

### Cloner le projet
```bash
git clone https://github.com/DgharMohamed/Blog-Laureat
cd blog-Laureat
git checkout sprint-1
```