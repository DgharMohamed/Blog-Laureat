# Sprint 0 — Initialisation et Cadrage du Projet

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 0 — Initialisation et Cadrage du Projet
- **Durée :** À confirmer
- **Date de début :** À confirmer
- **Date de fin :** À confirmer
- **Objectif principal :** Préparer l’environnement du projet, étudier les besoins des utilisateurs, concevoir la maquette de la page d’accueil, installer l’environnement Laravel avec une connexion MySQL, puis écrire et exécuter un premier test fonctionnel automatisé.

---

## 2. Travail à réaliser

### Bloc 1 — Préparation du projet
- Vérifier le dépôt Git existant, les dépôts distants (*remotes*) et la configuration des branches ; documenter toute correction nécessaire.
- Organiser et vérifier la structure de la documentation du projet (`docs/`, `scrum/`, `sprints/`, `tutoriels/`, `rapport/`).
- Confirmer l’accès aux outils du projet et documenter l’installation nécessaire.
- Consigner les éventuels problèmes de configuration et décisions en attente de validation.

### Bloc 2 — Étude des utilisateurs et cadrage fonctionnel
- Analyser les besoins des apprenants et lecteurs, des lauréats diplômés et de l’équipe pédagogique/administrateurs à partir de [vision-produit.md](../docs/produit/vision-produit.md) et [product-backlog.md](../scrum/product-backlog.md).
- Confirmer les utilisateurs cibles, les objectifs et le périmètre (*In-Scope / Out-of-Scope*) pertinents pour la première version.
- Passer en revue les User Stories **Must Have** et préparer la sélection initiale du Sprint 1, en commençant par **`US-01` : Lire un article complet**, en cohérence avec [sprints.md](./sprints.md).
- Noter les questions ouvertes, hypothèses et dépendances pouvant influencer l’implémentation.

### Bloc 3 — Conception UI/UX (Maquette de la page d’accueil)
- Définir les zones de contenu de la page d’accueil et le parcours utilisateur (*User Flow*).
- Réaliser le zonage (*zoning*) et le *wireframe* de la page d’accueil.
- Concevoir une maquette responsive de la page d’accueil (Tailwind CSS / Preline UI) adaptée aux écrans ordinateur et mobile.
- Présenter la maquette au Product Owner (formateur) et noter les ajustements demandés.

### Bloc 4 — Environnement technique et test automatisé
- Installer et initialiser l’application Laravel dans l’environnement du projet.
- Configurer la connexion de l’application à la base de données MySQL selon les paramètres du projet.
- Créer une route et une page fonctionnelle minimale (`/hello` — *Hello World*) pour vérifier le bon démarrage de l’application.
- Écrire et exécuter un premier test fonctionnel automatisé pour cette route avec **PHPUnit** (`HelloWorldTest`).
- Documenter les étapes d’installation et résoudre toute erreur rencontrée lors de l’exécution du test.

---

## 3. Definition of Done (DoD)

### Bloc 1 — Préparation du projet
- [ ] La configuration du dépôt Git et les accès nécessaires ont été vérifiés et documentés.
- [ ] L’arborescence de documentation du projet est organisée et les documents de départ sont présents.
- [ ] Les outils requis sont accessibles et les instructions d’installation sont documentées.

### Bloc 2 — Étude des utilisateurs et cadrage fonctionnel
- [ ] Les besoins des utilisateurs (apprenants, lauréats, équipe pédagogique) sont documentés et reliés à la documentation du projet.
- [ ] Les stories **Must Have** du Product Backlog ont été relues et la sélection initiale pour le Sprint 1 est préparée.
- [ ] Les questions ouvertes, hypothèses et dépendances connues sont consignées.

### Bloc 3 — Conception UI/UX
- [ ] Le User Flow et le wireframe de la page d’accueil sont disponibles dans l’espace de travail.
- [ ] La maquette de la page d’accueil couvre les formats ordinateur et mobile.
- [ ] Le Product Owner (formateur) a examiné et validé la maquette, ou ses retours sont notés pour correction.

### Bloc 4 — Environnement technique et test automatisé
- [ ] L’application Laravel démarre sans erreur bloquante.
- [ ] L’application se connecte à la base de données MySQL configurée sans erreur de connexion.
- [ ] La page fonctionnelle initiale (`/hello`) est accessible en environnement local.
- [ ] Le test fonctionnel automatisé (`PHPUnit`) s’exécute et réussit.
- [ ] Les étapes d’installation et les éventuels points techniques restants sont documentés.

### Validation du Sprint 0
- [ ] Le Product Owner (formateur) a passé en revue les livrables du Sprint 0 et validé la clôture du sprint (ou noté les actions restantes).

---

## 4. Notes de Sprint Review

- **Travail accompli :**
- **Travail restant :**
- **Problèmes ou blocages :**
- **Retours du Product Owner :**
