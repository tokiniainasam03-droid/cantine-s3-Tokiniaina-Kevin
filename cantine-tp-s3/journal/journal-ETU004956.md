# Journal de travail : ETU004956

- **Nom et prénom** : RAMANANTSOA Tokiniaina Eric Samoelina
- **Numéro d'étudiant** : ETU004956
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/tokiniainasam03-droid/cantine-s3-Tokiniaina-Kevin
- **Binôme** : RAKOTOMALALA Henintsoa Kevin ETU004956

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T2 : validation R1 et R2 (src/Validation.php) | f959110 | N1-01 à N1-14 | À compléter après la relecture par B |
| 2026-12-18 | T1 : route POST /reserver (public/index.php) | 10f146a | N1-09, N1-14 cas acceptés, réservation enregistrée avec montant 0 | À compléter après la relecture par B |
| | | | | |

## Difficultés rencontrées

- Le commit de T1 a échoué (« aucune modification n'a été ajoutée à la validation ») parce que j'avais oublié `git add public/index.php`. Solution : `git add` puis `git commit`.
- Le `git push` a été refusé : GitHub n'accepte plus le mot de passe. Solution : créer un jeton d'accès personnel avec le droit `repo` et le coller à la place du mot de passe.

## Apprentissages

Un commit n'enregistre que les fichiers ajoutés avec `git add` : il faut toujours vérifier avec `git status` avant de commiter. J'ai aussi compris qu'on travaille sur une branche par tâche et qu'on ne fusionne dans `main` que lorsque le code de l'autre (R3 et R4) est arrivé, sinon la route plante.