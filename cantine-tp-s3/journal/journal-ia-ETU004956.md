# Journal IA : ETU004956

- **Nom et prénom** : RAMANANTSOA Tokiniaina Eric Samoelina
- **Numéro d'étudiant** : ETU004956

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude (Anthropic) | Méthode de travail Git à deux sur le même projet (conflits au merge) | Gardée : une branche par tâche, un fichier par personne, pull avant de pousser | Appliquée dans notre dépôt (branche feature/t1-t2-reserver) | aucun (conseil) |
| 2 | 2026-12-18 | Claude (Anthropic) | Répartition A/B du niveau 1 et code de src/Validation.php (R1, R2) | Gardée| jeux d'essai N1-01 à N1-14 passés dans le navigateur  | f959110 |
| 3 | 2026-12-18 | Claude (Anthropic) | Code de src/Annulation.php et de la route POST /annuler/@id (R8) | [gardée / modifiée : ce que tu as changé] | [jeux d'essai N2-10 à N2-19 passés dans le navigateur] | 80dd123 |



## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : conflit des variables.

- Une partie de mon code que je sais expliquer sans l'aide de l'IA : le fichier `public/index.php`, qui contient les routes Flight. La route `GET /` affiche la page d'accueil avec le formulaire et la liste des réservations. Quand on clique sur « Réserver », le formulaire envoie ses champs à la route `POST /reserver`. Cette route lit les champs avec `Flight::request()->data->getData()`, enlève les espaces du nom avec `trim`, puis verifie les règles R1, R2, R3 et R4 dans cet ordre grâce à l'opérateur `??` : dès qu'une règle renvoie un message d'erreur, les suivantes ne sont pas testées. S'il n'y a aucune erreur, elle enregistre la réservation avec `INSERT` (statut `confirmee`, montant 0, date du jour reçue). Dans tous les cas, elle réaffiche la page avec `Flight::render`, en passant `message` et `type` (succès ou erreur) et, en cas d'erreur, les valeurs saisies pour remplir de nouveau le formulaire. Les routes doivent être déclarées avant `Flight::start()`, sinon elles ne sont pas prises en compte.