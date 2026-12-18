# Journal d'usage de l'IA individuel

**Nom et prénom :** RAMANANDRAIBE Harena Sarobidy
**Numéro étudiant :** ETU004293
**Binôme avec :** ANDRIANAVALONA Tiananiaina Anjarasoa Brandon (ETU004255)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | 13h40 | Assistant Claude, Sonnet 5.5 | Fonctions de disponibilité : chevauchement de séjours, réservations `CONFIRMEE` seulement, fermetures avec les mêmes bornes | Gardée | Aucune | Test sur `/devis` : erreur 500 | `bdc6998` |
| 1 | 13h50 | Assistant Claude, Sonnet 5.5 | Appeler ces fonctions dans `Devis.php` pour vérifier la disponibilité | Gardée | Méthodes de `Devis` passées en `public` | *(à compléter)* | *(à compléter)* |
| 2 | 14h00 | Assistant Claude, Sonnet 5.5 | Trouver la cause de l'erreur 500 sur `/devis` | Modifiée | `bungalow_id` remplacé par `id_bungalow` dans `Disponibilite.php` | Erreur 500 corrigée : *(à confirmer après relance)* | `7be4770` |
| 3 | 15h00 | Assistant Copilot SDK | Stocker en base les seuils et pourcentages des remises | Gardée | Table `regle_remise` ajoutée au schéma et règles par défaut ajoutées aux données de démonstration ; migration des bases existantes dans `Base.php` | Vérification : 4 règles présentes dans la base existante et 10 réservations conservées | `37ab9ee` |
| 4 | 15h10 | Assistant Claude, Sonnet 5.5 | Non-cumul des remises et montant en ariary (R10) | Gardée | choisir et montant ajoutées dans Remises.php, calcul en entiers (+ 50 avant intdiv) pour arrondir 0,5 vers le haut | 10 % contre 5 % : 10 % ; 10 % contre 10 % : longue durée ; 0 % contre 0 % : aucune remise ; montant(1005, 10) : 101 | `08a1702` |
| 6 | 15h25 | Assistant Claude, Sonnet 5.5 | Acompte (R12) | Gardée | Classe Acompte ajoutée avec montant : 30 % du net arrondi au millier supérieur, plafonné au net, net entier si l'arrivée est dans moins de 7 jours (Dates::ecartJours) | Net 100 000, arrivée à 30 jours : 30 000 ; net 101 000 : 31 000 ; net 500 : 500 ; arrivée dans 6 jours : 100 000 ; arrivée dans 7 jours : 30 000 | `d19ba88` |
| 7 | 15h40 | Assistant Claude, Sonnet 5.5 | Faire fonctionner R8 à R12 dans le devis (POST /devis) | Gardée | Appels de R8 à R12 intégrés dans Devis::calculer à la suite des nuits tarifées (sous-total, remise, net, taxe, total, acompte), avec une méthode ar() pour afficher les montants | curl sur /devis (bungalow 2, 1er → 9 février 2027, 2 adultes, 0 enfant, jour = 1er janvier 2027) : erreur 500 ; cause : table saison absente de la base | `9229ebd` |
| 8 | 16h08 | Assistant Copilot SDK | Corriger l'erreur 500 due à l'absence de la table `saison` sur une base existante | Gardée | `Base.php` crée la table `saison` et ajoute les six périodes de référence si elles manquent | Jeux A à H : résultats attendus ; séjours trop courts à Noël et en haute saison refusés ; séjour du 20 au 23 décembre accepté | `ceac566` |
| 9 | 16h39 | Assistant Copilot SDK | Implémenter l'enregistrement transactionnel des réservations (R15) | Gardée | Route `POST /reserver` et classe `Reservation` : verrou `BEGIN IMMEDIATE`, recalcul et vérification de disponibilité sur la même connexion, insertion avec l'acompte versé | `concurrence.php` : sans verrou, deux insertions ; avec verrou, seconde demande refusée ; route HTTP refuse une plage déjà réservée | `430db6c` |


## Bilan personnel (trois à cinq lignes)

1. Au début, l'IA n'a pas repéré que ma base SQLite existante n'avait pas la table `saison`. L'erreur 500 sur `/devis` et la vérification des tables m'ont permis de trouver le problème.
2. J'ai compris qu'une réservation doit recalculer le devis et revérifier la disponibilité avec la même connexion, dans une transaction.
3. R15 : `BEGIN IMMEDIATE` verrouille l'écriture avant la vérification; après l'insertion on valide avec `COMMIT`, et en cas d'erreur on annule avec `ROLLBACK`.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
