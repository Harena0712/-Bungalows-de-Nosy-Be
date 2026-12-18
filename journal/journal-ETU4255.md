# Journal de bord individuel 

**Nom et prénom :** ANDRIANAVALONA Tiananiaina Anjarasoa Brandon
**Numéro étudiant :** ETU004255
**Binôme avec :** RAMANDRAIBE Harena Sarobidy (ETU004293)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h02 | 1 | Validation des dates (R1) | `2a6358b` | Départ < arrivée : refus | R1 validée : refus correct lorsque la date de départ est antérieure à la date d'arrivée. |
| 2 | 18/12 12h07 | 1 | Vérifier capacité R3 | `903600e` | Ylang 2: 2 adultes et 2 enfants : refus | R3 validée : capacité dépassée, les enfants sont comptabilisés à raison d'une place pour deux enfants. |
| 3 | 18/12 12h36 | 1 | Vérifier condition séjour | `5064fe2` | 0 adultes | R4 validée : refus correct lorsqu'aucun adulte n'est présent dans le séjour. |
| 4 | 18/12 12h44 | 1 | Vérifier R1,R3,R4 | `7cccebe` | Ylang 2: 3 adultes et 2 enfants , arrivée : `2027-01-10` , départ : `2027-02-15.`| R1, R3 et R4 validées : les erreurs de capacité et de durée maximale sont affichées simultanément lorsque les dates sont valides. |
| 5 | 18/12 13h09 | 1 | Route `POST /devis` | `a16775d` |10 essais du niveau 1 | Route POST /devis fonctionnelle : les 10 jeux d'essai du niveau 1 ont été exécutés et vérifiés. |
| 6 | 18/12, 14h58 | 2 | Création du coefficient saisonnier (R5) | `34f0ae7` | Nuit du 14/07 à 120 %, nuit du 15/07 à 150 % | R5 : calcul du prix de chaque nuit selon son coefficient saisonnier. |
| 7 | 18/12, 14h59 | 2 | Affichage du détail des prix | `3f05997` | Séjour du 14/07/2027 au 17/07/2027 | Affichage du détail nuit par nuit : date, prix de base, saison et prix de la nuit. | 
| 8 | 18/12, 15h08 | 2 | Majoration week-end (R6) | `36a7d4d` | Nuit du vendredi 16/07/2027 : saison haute à 150 % et week-end à 120 % | R6 validée : majoration de 20 % les vendredis et samedis, multipliée par le coefficient saisonnier. |
| 9 | 18/12, 15h21 | 2 | Vérification de la durée minimale du séjour (R7) | `0b0ee44` | 1 nuit en basse saison, 2 nuits en haute saison, 4 nuits à Noël et 5 nuits à Noël | R7 validée : les quatre tests réalisés respectent les durées minimales définies dans le cahier des charges. |
| 10 | 18/12, 16h23 | 3 | Création de la fonction d'annulation (R13) | `0cb21d6` | Annulation de la réservation n° 3 | Création de la fonction permettant de retrouver une réservation, vérifier son statut et effectuer son annulation. |
| 11 | 18/12, 16h25 | 3 | Détermination du pourcentage de pénalité (R13, R14) | `bc2dbc2` | Annulation à 7 jours de l'arrivée : pénalité de 30 % | Calcul du pourcentage de pénalité selon le nombre de jours avant l'arrivée et prise en compte du doublement des seuils lorsque l'arrivée est en haute saison. |
| 12 | 18/12, 16h26 | 3 | Création de la route POST /annuler/@id | `a85c263` | Annulation de la réservation n° 3 avec la date du 03/01/2027 | Route d'annulation opérationnelle : pénalité de 136 800 Ar, remboursement de 200 Ar et reste dû de 0 Ar. |



## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `b73c0d8` | La requête compte deux fois les fermetures qui touchent une réservation | `7d8e3f4` |
| 2 | `3b5a8f1` | Le pourcentage de fidélité est écrit en dur à deux endroits | `f6e07c3` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `194a344` |
| 2 | `niveau-2` | `2cc1039` |
| 3 | `niveau-3` | `38c82e8` |