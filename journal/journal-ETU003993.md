# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RANTSOAVINA Tolotranasandratra Santatra Sarobidy
**Numéro étudiant :** ETU003993
**Binôme avec :** RAHARIMIRANTY Gaelle Gilbertine Ben Ybe (ETU004144)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/ 11:59:11 | 1 | ajout de route POST /devis | `76ef43b` | Tableau à la main : 4 cas sur 4 | Dessin de deux segments fait sur papier avant de coder |
| 2 | 18/12 12:03:30  | 1 | R1: vérification de l'arrivé strictement antérieur au départ | `a8e6aea` | 18/12/2026 -> 15/12/2026 = refus | message d'erreur afficher clairement |
| 3 | 18/12 12:15:56 | 1 | R4: vérification des adultes et de durée max | `bccf654` | 0 adultes, 5 enfants, 40 jours, refusé | les 2 érreurs sont tous deux listés |
| 4 | 18/12 13h30 | 2 | Séjour minimal (R7) | `d4c2e76` | 24 → 27 décembre 2027 : refus | La boucle sur les nuits ne s'arrête pas à la première nuit de haute saison |
| 5 | 18/12 14h10 | 2 | Remises, non-cumul, fidélité (R8 à R10) | `3b5a8f1` | Exemples C, D, D2, E | Fidélité absente en haute saison, testée sur E |
| 6 | 18/12 14h40 | 2 | Taxe et acompte (R11, R12) | `f6e07c3` | Exemples G et H | Acompte arrondi au millier supérieur |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `91d2e6c` | Le contrôle de date mélange lecture et règle métier : séparer | `2a6b9c0` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | | |
| 2 | `niveau-2` | `f6e07c3` |
| 3 | | |
