# Journal de bord individuel (exemple rempli)

**Nom et prénom :** RAMANANDRAIBE Harena Sarobidy
**Numéro étudiant :** ETU004293
**Binôme avec :** ANDRIANAVALONA Tiananiaina Anjarasoa Brandon (ETU004255)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h40 | 1 | Fonctions de disponibilité (R2) | `bdc6998` | Cheuvauchement : erreur 500 | Erreur 500 sur /devis : Disponibilite.php utilisait la colonne bungalow_id au lieu de id_bungalow (PDOException)|
| 2 | 18/12 14h00 | 1 | Correction de fonctions de disponibilité (R2) | `7be4770` | Cheuvauchement : refus | Colonne bungalow_id corrigée en id_bungalow dans Disponibilite.php : l'erreur 500 sur /devis venait de là|
| 3 | 18/12 14h40 | 2 | Fonction remise de longue durée (R8) | `debdb4e` | 6 nuits : 0 % ; 7 nuits : 10 % ; 14 nuits : 15 % | pourcentageLongueDuree ajoutée dans Remises.php, nombre de nuits calculé avec Dates::ecartJours |
| 4 | 18/12 14h50 | 2 | Fonction remise de fidélité (R9) | `358a379` | 1 séjour terminé : 0 % ; 2 : 5 % ; 5 : 8 % ; une nuit de haute saison : 0 % | sejoursTermines et pourcentageFidelite ajoutées dans Remises.php |
| 5 | 18/12 15h10 | 2 | Remises R8 et R9 lues dans la table regle_remise | `1c45d53` | 6 nuits : 0 % ; 7 : 10 % ; 14 : 15 % ; 1 séjour terminé : 0 % ; 2 : 5 % ; 5 : 8 % ; haute saison : 0 % | Seuils et pourcentages déplacés du code vers la table regle_remise, avec une seule fonction pourcentageSelonSeuil pour les deux remises |
| 6 | 18/12 15h15 | 2 | Taxe de séjour (R11) | `ee537dd` | 2 adultes, 3 nuits : 12 000 Ar ; 2 adultes, 7 nuits : 28 000 Ar ; 2 adultes, 10 nuits : 28 000 Ar ; 2 adultes et 3 enfants, 3 nuits : 12 000 Ar | Classe Taxe ajoutée avec montant : 2 000 Ar par adulte et par nuit, limitée aux 7 premières nuits |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `bdc6998` | La requête compte deux fois les fermetures qui touchent une réservation |  |
| 2 | `358a379` | Le pourcentage de fidélité est écrit en dur à deux endroits | `1c45d53` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `194a344` |
| 2 | `niveau-2` | `2cc1039` |
| 3 | `niveau-3` | `38c82e8` |
