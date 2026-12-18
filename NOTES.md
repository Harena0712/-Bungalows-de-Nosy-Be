# Notes du binôme

**Binôme :** Brandon ANDRIANAVALONA (A) et HARENA RAMANANDRAIBE (B)
**Groupe / classe :** B / L3

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Tarification saisonnière (R5), majoration week-end (R6), séjour minimal (R7) | Remises longue durée et fidélité (R8, R9), choix de la remise (R10), taxe de séjour (R11), acompte (R12) |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Devis` : valider la demande (R1, R2, R3)
- `Disponibilite` : verification de disponibilité d'une reservation (R2)


| Classe | Rôle |
|-------|-------|
| Disponibilite | Vérifie les réservations confirmées et les périodes de fermeture (R2). | 
| Devis | Regroupe les validations de la demande (R1, R3, R4), la vérification du séjour minimal (R7) et les calculs de tarification saisonnière et de week-end (R5, R6). | 

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date d'arrivée antérieure à la date du jour | Refuser la demande	| Test avec une arrivée passée |
| 2	| R1 | Date de départ égale à la date d'arrivée | Refuser la demande | Test avec les deux dates identiques |
| 3	| R1 | Date inexistante (ex. 30 février) | Refuser la demande | Test avec une date invalide |
| 4	| R3 | Deux enfants de moins de 12 ans | Compter les deux enfants comme une seule place	| Test avec deux enfants |
| 5	| R3 | Nombre de personnes supérieur à la capacité | Refuser la demande	| Test avec Ylang et 3 adultes |
| 6	| R4 | Aucun adulte dans le séjour | Refuser la demande	| Test avec 0 adulte |
| 7	| R4 | Séjour de exactement 30 nuits | Accepter cette durée	| Test du 01/01 au 31/01 |
| 8	| R4 | Séjour de 31 nuits | Refuser la demande | Test du 01/01 au 01/02 |
| 9	| R1, R3, R4 | Dates invalides et capacité dépassée simultanément | Afficher uniquement les erreurs de dates | Test avec dates invalides et occupation excessive |
| 10 | R3, R4 | Capacité dépassée et séjour supérieur à 30 nuits | Afficher les deux refus ensemble | Test avec Ylang, 3 adultes et séjour de 36 nuits |
| 11 | R5 | Nuit en saison moyenne | Appliquer le coefficient de 120 % | Tester une nuit du 14 juillet. | 
| 12 | R5 | Nuit en saison haute | Appliquer le coefficient de 150 % | Tester une nuit du 15 juillet. |
| 13 | R5 | Nuit en saison basse | Appliquer le coefficient de 100 % | Tester une nuit du 10 février. |
| 14 | R5 | Séjour traversant deux saisons différentes | Appliquer le coefficient correspondant à chaque nuit | Tester du 14 au 17 juillet.
| 15 | R5 | Période haute saison traversant deux années | Appliquer le coefficient de 150 % du 15 décembre au 5 janvier inclus | Tester des nuits autour du Nouvel An. |
| 16 | R6 | Nuit du vendredi | Ajouter une majoration de 20 % | Tester une nuit du vendredi. |
| 17 | R6 | Nuit du samedi | Ajouter une majoration de 20 % | Tester une nuit du samedi. |
| 18 | R6 | Nuit en saison haute et pendant le week-end | Multiplier les deux coefficients | Tester une nuit de vendredi en haute saison. |
| 19 | R6 | Nuit en semaine | Ne pas appliquer la majoration du week-end | Tester une nuit du mercredi. |
| 20 | R7 | Séjour d'une nuit en basse saison | Accepter le séjour | Tester une nuit en février. |
| 21 | R7 | Séjour de 2 nuits en haute saison | Refuser le séjour | Tester du 15 au 17 juillet. |
| 22 | R7 | Séjour de 3 nuits en haute saison | Accepter le séjour | Tester un séjour de 3 nuits en juillet. |
| 23 | R7 | Séjour de 4 nuits pendant la période de Noël | Refuser le séjour | Tester du 24 au 28 décembre. | 
| 24 | R7 | Séjour de 5 nuits pendant la période de Noël | Accepter le séjour | Tester du 24 au 29 décembre. |
| 25 | R7 | Séjour touchant la période de Noël et la haute saison | Appliquer le minimum le plus élevé, soit 5 nuit | Tester un séjour traversant le 24 décembre. | 

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|


| 28 jours ou plus | 0 % | 0 % | 
| 14 à 27 jours | 0 % | 30 % |
| 7 à 13 jours | 30 % | 30 % | 
| 4 à 6 jours | 70 % | 70 % |
| 2 à 3 jours | 70 % | 100 % |
| 0 à 1 jour | 100 % | 100 % |

| Arrivée déjà passée | 100 % | 100 % |

## Réponses aux questions

1. `arrivee1 < depart2 ET arrivee2 < depart1`, avec des comparaisons strictes
2. Le départ libère le bungalow le matin et l'arrivée l'occupe le soir : aucune nuit n'est partagée. Exemple : une chambre d'hôtel libérée à 11 h et reprise à 15 h le même jour
3. En C, la remise de fidélité est applicable mais écartée car elle ne se cumule pas avec la remise longue durée plus élevée ; en E, elle est inapplicable car le séjour comprend une nuit de haute saison.
4. La taxe est plafonnée aux sept premières nuits : 2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar.
5. Le 14 juillet, 13 jours avant l'arrivée correspond au palier de 30 % ; le 15 juillet est en haute saison, où les seuils doublés font passer ces 13 jours au palier de 70 %.
6. Supprimer la réservation ferait perdre l'historique du séjour et les données financières, notamment le versement et les montants de pénalité ou de remboursement.
7. Sans verrou : A vérifie libre → B vérifie libre → A insère → B insère ; `BEGIN IMMEDIATE` verrouille avant la vérification, donc B ne peut pas valider une disponibilité déjà prise.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
