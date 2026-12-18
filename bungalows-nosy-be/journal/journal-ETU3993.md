# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RANTSOAVINA Tolotranasandratra Santatra Sarobidy
**Numéro étudiant :** ETU3993
**Binôme avec :** RAHARIMIRANTY Gaelle Gilbertine Ben Ybe (ETU4144)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12/ 11:59 | 1 | ajout de route POST /devis | `76ef43b` | Tableau à la main : 4 cas sur 4 | Dessin de deux segments fait sur papier avant de coder |
| 2 | 18/12 12:03  | 1 | R1: vérification de l'arrivé strictement antérieur au départ | `a8e6aea` | 18/12/2026 -> 15/12/2026 = refus | message d'erreur afficher clairement |
| 3 | 18/12 12:15 | 1 | R4: vérification des adultes et de durée max | `bccf654` | 0 adultes, 5 enfants, 40 jours, refusé | les 2 érreurs sont tous deux listés |
| 4 | 18/12 14:31 | 2 | R5 : saison haute | `a1f3d42` | | |
| 5 | 18/12 14:47| 2 | R5 : saisons moyenne et basse  | `eda3ad2`| | |
| 6 | 18/12 14:56 | 2 | R5 : détails et calcul du prix  | `96ce242`| | |
| 7 | 18/12 15:00 | 2 | R5 : affichage des détails et du prix calculé  | `4311423` |20 décembre 2026 au 10 janvier 2027, on voi le changement de prix selon les saisons| ça marhce |
| 8 | 18/12 15:12 | 2 | R6 : condition week-end  | `5468ffc` | 25 décembre 2026 au 10 janvier 2027, on voit le changement de prix selon les saisons, et en plus d'augmentation en weekend | ça marhce mais avec un mauvais visuel, à ajouter plutards des pagination et des indications de weekend|
| 9 | 18/12 15:41 | 2 | R11 : ajout des taxes pour adult only dans Tarification  | `2f78a6e`| 10 janvier au 20 janvier pour un adulte et un enfant,valeur de taxe = 14000 | |
| 10 | 18/12 16:35 | 2 | R9: Debug des dates non appelés en index  | `7e8c7bf`| Baobab, Randria Faly, 15 janvier au 1er février, remise 8% affiché | ne marche qu'avec les clients enregistré en base de donnée |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `fb83e2b` | "J'ai déjà ajouter le Post /devis, n'en fait pas pour éviter les conflits" | `76ef43b`  | Conflits corriger dans index
| 2 | `cc5047e` | | `e2bd680`  |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `39f9d6d`|
| 2 | `niveau-2` | `1217f9d`|
| 3 | | |
