---
marp: true
theme: default
paginate: true
size: 16:9
---

# Revue de Sprint et Rétrospective
## Plateforme d’offres d’emploi et de stage

**Démontrer le produit, recueillir les retours et s’améliorer**

---

## Plan de la présentation

1. Distinguer **Sprint Review** et **Sprint Retrospective**.
2. Préparer et conduire la **démonstration** en direct.
3. Comprendre la validation **Go / No-Go** et l’adaptation du Backlog.
4. Mener une **Rétrospective** et définir une action d’amélioration.

---

## Deux événements, deux objectifs

| Sprint Review | Sprint Retrospective |
| --- | --- |
| Orientée **produit** | Orientée **méthode et équipe** |
| Démonstration devant le Product Owner | Bilan interne de l’équipe Scrum |
| Retours, **Go / No-Go**, adaptation du Backlog | Actions d’amélioration pour le prochain Sprint |

- **Review :** *Qu’avons-nous livré et quelle est la suite ?*
- **Retrospective :** *Comment améliorer notre façon de travailler ?*

---

## Préparer une Sprint Review efficace

- Lancer l’application avec un jeu de données réaliste.
- Vérifier que chaque story respecte la **Definition of Done (DoD)**.
- Préparer un scénario concret incluant les cas limites (liste vide, aucun résultat).
- Privilégier la **démonstration en direct** plutôt que de simples diapositives.

---

## Scénario de démonstration (`US1` & `US2`)

1. Ouvrir la liste des offres (`US1`) : intitulé, type (`emploi` / `stage`) et domaine.
2. Filtrer par domaine professionnel et par type (`US2`).
3. Tester une combinaison sans résultat pour montrer le message « aucune offre trouvée ».
4. Vérifier l’affichage lorsque la liste est vide.

---

## Validation Go / No-Go et adaptation du Backlog

- **Go :** les critères d’acceptation de `US1` et `US2` sont validés ; on peut passer à la suite.
- **Retour utilisateur recueilli :** *« Ajouter un bouton pour réinitialiser les filtres et afficher la date de publication. »*
- Le **Product Owner** enregistre ce retour et l’ajoute au **Product Backlog** pour priorisation future.

---

## Sprint Retrospective : bilan du Sprint

- **Ce qui a bien fonctionné :** affichage et filtrage complets, gestion claire des cas vides.
- **Ce qui a posé problème :** différence entre `domaine_id` dans les données et `nom` dans le filtre.
- **Ce que nous avons appris :** valider la structure des données avant de coder le filtrage.

---

## Plan d’action d’amélioration

| Action | Responsable | Mesure de réussite |
| --- | --- | --- |
| Documenter et valider le format JSON/API avant de coder | Développeur API / Données | Zéro blocage sur les noms de champs |
| Préparer un jeu de données de démo complet | Chargé de démo | Démo prête en moins de 5 min |
| Tester chaque story sur données réelles avant *Terminé* | L’équipe | Aucun bug bloquant en Review |

---

## En résumé

- **Review** → démontrer la valeur livrée, obtenir le **Go / No-Go**, ajuster le **Product Backlog**.
- **Retrospective** → analyser la méthode de travail et repartir avec des **actions mesurables**.
