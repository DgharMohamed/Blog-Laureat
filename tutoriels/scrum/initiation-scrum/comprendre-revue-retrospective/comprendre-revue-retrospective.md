# Fiche de synthèse — Revue de Sprint et Rétrospective

## 1. Concepts clés

- **Sprint Review :** présentation du travail terminé devant le formateur (Product Owner) et les parties prenantes pour inspecter l’incrément produit et recueillir des retours.
- **Go / No-Go :** décision de validation par le Product Owner permettant de confirmer que le résultat attendu est atteint et de passer à la suite.
- **Sprint Retrospective :** bilan court de l’équipe à la fin du Sprint pour analyser sa méthode de travail et choisir des améliorations concrètes pour le Sprint suivant.

---

## 2. Différence entre Sprint Review et Sprint Retrospective

Bien que les deux événements aient lieu en fin de Sprint, ils ont des objectifs bien distincts :

| Critère | Sprint Review | Sprint Retrospective |
| --- | --- | --- |
| **Objet principal** | **Le produit** livré (fonctionnalités, valeur) | **La façon de travailler** (méthode, organisation, qualité) |
| **Question clé** | *Qu’avons-nous construit et que faire ensuite ?* | *Comment avons-nous travaillé et comment nous améliorer ?* |
| **Participants** | Équipe Scrum + Product Owner (formateur) / parties prenantes | Équipe Scrum uniquement |
| **Résultat attendu** | Retours, validation **Go / No-Go** et adaptation du Product Backlog | Actions d’amélioration concrètes et mesurables pour le prochain Sprint |

> Les retours sur l’interface ou les fonctionnalités appartiennent à la **Sprint Review** ; les décisions pour améliorer l’organisation du travail appartiennent à la **Sprint Retrospective**.

---

## 3. Application au Projet Technique — Plateforme d’offres d’emploi et de stage

Dans la continuité de [decouvrir-sprint-planning.md](../decouvrir-sprint-planning/decouvrir-sprint-planning.md), le Sprint s’achève avec les deux User Stories **Must** livrées (`US1` — consulter la liste des offres, et `US2` — filtrer par domaine professionnel et par type).

### Exemple de démonstration en Sprint Review

Avant la séance, l’application est lancée avec des données de test réalistes (offres d’emploi et de stage rattachées aux domaines de la branche `S3`) et vérifiée par rapport à la **Definition of Done (DoD)** :

1. **Affichage du catalogue (`US1`) :** ouvrir la page des offres et montrer la liste avec l’intitulé, le type (`emploi` ou `stage`) et le domaine professionnel de chaque offre.
2. **Filtrage combiné (`US2`) :** sélectionner un domaine professionnel (par exemple *Développement Web*) puis un type (*Stage*) et montrer que seules les offres correspondantes s’affichent.
3. **Cas limites :** saisir une combinaison sans offre correspondante pour montrer le message clair « aucune offre trouvée », puis vérifier aussi le comportement lorsque la liste d’offres est vide.
4. **Validation Go / No-Go et retours :** le formateur (Product Owner) vérifie que `US1` et `US2` respectent les critères d’acceptation (**Go**), puis formule un retour pour la suite :
   - *Retour simulé :* « Pouvoir réinitialiser les filtres en un clic et afficher la date de publication sur chaque offre. »
   - *Suite donnée :* ce retour est ajouté ou affiné dans le **Product Backlog** pour un prochain Sprint, sans être imposé automatiquement.

### Exemple de Sprint Retrospective et action d’amélioration

#### Bilan rapide du Sprint
- **Points forts :** la liste et le filtrage fonctionnent avec les cas normaux et les cas « aucun résultat ».
- **Blocage rencontré :** un décalage entre le champ `domaine_id` des offres et le champ `nom` utilisé par le filtre a retardé la mise au point de `US2`.
- **Enseignement :** vérifier le format exact des données JSON/API avant de coder les filtres évite les retours en arrière.

#### Plan d’action d’amélioration pour le prochain Sprint

| Priorité | Action d’amélioration | Responsable | Critère de réussite |
| --- | --- | --- | --- |
| 1 | Rédiger et valider le contrat des données JSON/API (noms exacts des champs comme `domaine_id`, `type`, `titre`) avant le début du développement. | Développeur en charge des données / API | Zéro blocage dû à une différence de nom de champ durant le Sprint suivant. |
| 2 | Préparer un jeu de données de démonstration complet (plusieurs domaines, emploi/stage, cas vide) avant la fin du Sprint. | Développeur chargé de la démo | Démonstration prête et testée en moins de 5 minutes avant la Sprint Review. |
| 3 | Tester chaque User Story avec des données réelles avant de la passer en **Terminé**. | L’équipe | Aucune anomalie bloquante détectée pendant la Sprint Review. |

---

## 4. Déroulement type de la Rétrospective

1. **Poser le cadre :** rappeler l’objectif d’amélioration continue dans un climat constructif, sans chercher de coupable.
2. **Recueillir les faits :** lister ce qui a bien fonctionné et ce qui a freiné le Sprint avec des exemples concrets.
3. **Identifier les causes :** comprendre pourquoi un blocage est apparu.
4. **Choisir les actions :** retenir 1 à 3 actions réalistes, avec un responsable et un critère mesurable pour le Sprint suivant.
