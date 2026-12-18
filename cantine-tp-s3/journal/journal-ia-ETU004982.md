# Journal IA : ETU<numéro>

> Copiez ce fichier dans `journal/` sous le nom `journal-ia-ETU<numéro>.md`.
> L'IA est autorisée **à condition d'être déclarée ici**. Un usage non déclaré est sanctionné par une note négative.
> Aucun usage d'IA ? Écrivez « Aucun usage d'IA » dans la section ci-dessous et gardez le fichier.

- **Nom et prénom** :RAKOTOMALALA Henintsoa Kevin 
- **Numéro d'étudiant** : ETU004982

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Travailler avec des branches Git, nom `feature/...` | Gardée : j'ai choisi moi-même le nom de ma branche | Commandes exécutées, branche visible sur GitHub | Aucun |
| 2 | 2026-12-18 | Claude | Écrire `Disponibilite.php` (R3 et R4) | Gardée après lecture : requête préparée, réservations annulées exclues, pas d'horloge | Script de test local : N1-16 à N1-24 conformes | b4266df |
| 3 | 2026-12-18 | Claude | Erreurs d'environnement : chemin de `vendor/autoload.php`, SSH bloqué sur le port 22 | Gardée : fichier déplacé dans `cantine-tp-s3/`, SSH configuré sur le port 443 | Le test a fonctionné, `ssh -T` et `git push` réussis | Aucun |
| 4 | 2026-12-18 | Claude | Réparer un commit fait sur `main` au lieu de ma branche | Gardée : `main` remis sur `origin/main`, commit conservé sur ma branche | `git log --graph`, PR n° 1 créée sans conflit | b4266df |
| 5 | 2026-12-18 | Claude | Remplir mes journaux | Modifiée : faute de frappe corrigée dans le pseudo de A | Relecture ligne par ligne | Aucun |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :
  Le bloc de commandes pour créer la branche était fragile : la branche existait déjà, mais `add` et `commit` se sont exécutés quand même, sur `main`. Je l'ai vu dans le terminal (`[main 2a73647]`). Je lance maintenant les commandes une par une et je vérifie avec `git status`.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA :
  <À compléter par toi, seulement si c'est vrai.>