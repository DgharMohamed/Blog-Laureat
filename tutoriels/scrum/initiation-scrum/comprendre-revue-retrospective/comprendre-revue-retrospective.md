# Fiche de synthèse — Revue de Sprint et Rétrospective

## 1. Différence entre Sprint Review et Sprint Retrospective

| Critère | Sprint Review | Sprint Retrospective |
| --- | --- | --- |
| **But** | Présenter **le produit** terminé | Améliorer **la façon de travailler** |
| **Avec qui ?** | Équipe + formateur (**Product Owner**) | Équipe uniquement |
| **Question clé** | *Qu’avons-nous livré et que faire ensuite ?* | *Qu’est-ce qui a bien marché ou bloqué ?* |
| **Résultat** | Validation **Go / No-Go** + retours sur le Backlog | 1 à 3 actions d’amélioration concrètes |

---

## 2. Exemple de démonstration Review (Projet Technique)

Sur la **Plateforme d’offres d’emploi et de stage** (`US1` et `US2`) :

1. Ouvrir la page des offres et montrer l’intitulé, le type (`emploi`/`stage`) et le domaine (`US1`).
2. Filtrer par domaine + type pour afficher uniquement les offres correspondantes (`US2`).
3. Tester une recherche sans résultat et une liste vide pour montrer les messages d’erreur/vide.
4. **Validation Go / No-Go :** le formateur valide `US1` et `US2` (**Go**) et propose un ajout pour la suite : *« Ajouter un bouton pour réinitialiser les filtres »* → noté dans le **Product Backlog**.

---

## 3. Exemple de Rétrospective et plan d’amélioration

- **Point fort :** affichage, filtrage et cas vides fonctionnels.
- **Blocage rencontré :** différence entre `domaine_id` et `nom` dans les données JSON.

| Action d’amélioration | Responsable | Critère de réussite |
| --- | --- | --- |
| Vérifier les noms exacts des champs JSON/API avant de coder les filtres | Développeur données/API | Zéro blocage de champ au prochain Sprint |
| Préparer un jeu de données complet avant la démo | Chargé de démo | Démo prête en moins de 5 minutes |
