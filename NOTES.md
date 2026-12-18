# Notes du binôme

**Binôme :** Brandon ANDRIANAVALONA (A) et HARENA RAMANANDRAIBE (B)
**Groupe / classe :** B / L3

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Devis` : valider la demande (R1, R2, R3)
- `Disponibilite` : verification de disponibilité d'une reservation (R2)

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

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. `arrivee1 < depart2 ET arrivee2 < depart1`, avec des comparaisons strictes
2. Le départ libère le bungalow le matin et l'arrivée l'occupe le soir : aucune nuit n'est partagée. Exemple : une chambre d'hôtel libérée à 11 h et reprise à 15 h le même jour

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
