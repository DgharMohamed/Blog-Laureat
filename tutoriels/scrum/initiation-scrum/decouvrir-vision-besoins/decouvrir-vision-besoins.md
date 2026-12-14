# Fiche de synthèse — Vision produit et besoins utilisateurs

## 1. Concepts importants

- **POV (Point of View) :** utilisateur cible, besoin et problème à résoudre.
- **Product Goal :** objectif principal à long terme du produit.
- **Persona :** portrait représentatif d’un utilisateur et de ses besoins.
- **User Story :** description courte d’un besoin du point de vue de l’utilisateur.
- **INVEST :** six critères qui aident à rédiger de bonnes User Stories.
- **Critères d’acceptation :** conditions observables permettant de vérifier une fonctionnalité.
- **MVP :** première version du produit, simple mais utile.

## 2. Le Point de Vue (POV)

Le **Point de Vue** décrit un utilisateur, son besoin et la raison de ce besoin. Il aide à comprendre le problème avant de décider quelle fonctionnalité développer.

On peut le formuler ainsi :

> **[Utilisateur]** a besoin de **[besoin]** parce que **[raison ou problème observé]**.

**Exemple pour le projet de recherche d’emploi et de stage :**

> Un jeune diplômé a besoin de trouver facilement des offres d’emploi et de stage adaptées à son domaine parce qu’il commence sa recherche après ses études.

## 3. La vision produit — Product Goal

Le **Product Goal** est l’objectif principal à long terme du produit. Il donne une direction commune aux décisions et aux éléments du Product Backlog.

**Product Goal :**

> Proposer une plateforme web qui aide les étudiants en fin d’études et les jeunes diplômés à repérer des offres d’emploi et de stage, en organisant les opportunités par domaines professionnels.

## 4. Personas

### Sara — Jeune diplômée

- Elle vient de terminer ses études et cherche un emploi ou un stage.
- Elle veut repérer les offres correspondant à son domaine.
- Elle a besoin de consulter les informations sur les offres facilement.

### Adam — Administrateur

- Il organise les domaines professionnels utilisés par la plateforme.
- Il veut ajouter de nouveaux domaines avec leur nom et leur description.
- Il a besoin de retrouver les domaines déjà enregistrés.

## 5. Les User Stories et les critères INVEST

Une **User Story** décrit brièvement une fonctionnalité du point de vue de la personne qui l’utilise. Le format courant est :

> **En tant que** [utilisateur], **je veux** [besoin ou action], **afin de** [bénéfice attendu].

Une bonne User Story suit les critères **INVEST** :

- **I — Indépendante :** elle peut être réalisée sans dépendre inutilement d’une autre story.
- **N — Négociable :** elle décrit un besoin, sans imposer tous les détails de réalisation.
- **V — Valuable (utile) :** elle apporte une valeur à l’utilisateur.
- **E — Estimable :** l’équipe comprend suffisamment le travail pour l’estimer.
- **S — Small (petite) :** elle peut être réalisée dans un Sprint.
- **T — Testable :** il est possible de vérifier si le besoin est satisfait.

Les **critères d’acceptation** précisent les conditions observables qui permettent de valider la User Story.

## 6. User Stories de la plateforme d’offres d’emploi

Le projet vise à faciliter la recherche d’emplois et de stages. Dans la [branche S3](https://github.com/DgharMohamed/Projet-Technique/tree/S3), la gestion des domaines est déjà commencée : l’administrateur peut consulter et ajouter des domaines. La consultation et la recherche d’offres restent à développer.

### US1 — Rechercher un emploi ou un stage

**En tant qu’étudiant en fin d’études ou jeune diplômé, je veux rechercher des offres par domaine professionnel et par type (emploi ou stage) afin de trouver rapidement des opportunités adaptées à mon profil.**

**Critères d’acceptation :**

- Les offres d’emploi et de stage disponibles sont affichées.
- Chaque offre indique au minimum son intitulé, son type (emploi ou stage) et son domaine professionnel.
- L’utilisateur peut sélectionner un domaine et un type d’offre pour filtrer les résultats.
- Les résultats affichés correspondent aux filtres sélectionnés.
- Si aucune offre ne correspond aux filtres, un message l’indique.

Cette fonctionnalité représente l’objectif produit ; elle n’est pas encore présente dans la branche S3.

### US2 — Gérer les domaines professionnels

**En tant qu’administrateur, je veux consulter et ajouter des domaines professionnels afin d’organiser les offres d’emploi et de stage.**

**Critères d’acceptation :**

- La page récupère les domaines depuis l’API avec une requête `GET` et les affiche dans un tableau avec leur nom et leur description.
- L’administrateur peut saisir le nom et la description d’un domaine dans le formulaire.
- À l’envoi, l’application transmet les données à l’API avec une requête `POST`.
- Le domaine ajouté est conservé dans le fichier de données JSON et apparaît dans la liste actualisée.

Cette gestion des domaines est disponible dans la branche S3. La gestion des offres n’y est pas encore implémentée.

## 7. MVP visé

### Fonctions incluses dans la première version

- Afficher les offres d’emploi et de stage disponibles.
- Indiquer pour chaque offre son intitulé, son type et son domaine professionnel.
- Filtrer les offres par domaine professionnel et par type (emploi ou stage).
- Permettre à l’administrateur de consulter et d’ajouter des domaines professionnels.

### Évolutions possibles

- Ajouter des filtres avancés pour affiner la recherche.
- Permettre aux candidats d’enregistrer des offres favorites.
- Envoyer des notifications sur les nouvelles offres.

## 8. Validation du MVP

Le MVP visé répond au besoin de base lorsque :

- Un jeune diplômé peut consulter les offres d’emploi et de stage disponibles.
- Il peut filtrer les offres par domaine professionnel et par type (emploi ou stage).
- L’administrateur peut consulter les domaines existants et en ajouter un nouveau.

Les critères d’acceptation servent à vérifier ces résultats. Dans la branche S3, seule la gestion des domaines est déjà disponible ; la recherche d’offres fait partie du travail à réaliser.
