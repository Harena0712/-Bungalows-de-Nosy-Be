# Journal de bord individuel 

**Nom et prénom :** ANDRIANAVALONA Tiananiaina Anjarasoa Brandon
**Numéro étudiant :** ETU004255
**Binôme avec :** RAMANDRAIBE Harena Sarobidy (ETU004293)


## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1	| 12h00 | ChatGPT, GPT-6 | Comprendre le fonctionnement de intdiv() en PHP	| Gardée | Utilisation de intdiv($enfants + 1, 2) pour calculer le nombre de places occupées par les enfants | Tests de capacité avec différents nombres d'enfants | `903600e` | 
| 2 | 12h15	| ChatGPT, GPT-6 | Comprendre le fonctionnement de array_merge() en PHP | Gardée | Utilisation de array_merge() pour regrouper les erreurs des validations R3 et R4	| Test avec capacité dépassée et séjour supérieur à 30 nuits | `7cccebe` | 
| 3 | 12h25	| ChatGPT, GPT-6 | Comprendre le fonctionnement de self en PHP | Gardée	| Utilisation de self:: pour appeler les méthodes internes de la classe Devis | Relecture de la classe Devis et vérification des appels entre méthodes | `7cccebe` | 
| 4 | 12h35	| ChatGPT, GPT-6 | Comprendre comment organiser les validations R1, R3 et R4 dans une classe Devis | Modifiée | Adaptation du code proposé à l'architecture existante avec Base.php et Dates.php | Tests des dates, de la capacité et des conditions du séjour | `7cccebe` | 
| 5 | 12h45	| ChatGPT, GPT-6 | Comprendre le fonctionnement de la date du jour simulée dans le formulaire | Gardée | Utilisation du champ jour pour simuler la date actuelle pendant les tests | Essais avec une date d'arrivée passée et une date future | `a16775d` | 
| 6 | 14h05 | ChatGPT, GPT-6 | Comprendre le fonctionnement de DateTimeImmutable en PHP. | Gardée | Utilisation de DateTimeImmutable pour parcourir les nuits du séjour et examiner les dates une par une. | Relecture du calcul des nuits et tests des périodes saisonnières et des durées minimales. | `0b0ee44` |
| 7 | 14h08 | ChatGPT, GPT-6 | Comprendre le fonctionnement de PHP_ROUND_HALF_UP en PHP. | Gardée | Utilisation de cet arrondi pour calculer les tarifs des nuits en tenant compte des coefficients saisonniers et week-end. | Vérification des montants calculés et du total de plusieurs nuits. | `34f0ae7` | 
| 8 | 14h15 | ChatGPT, GPT-6 | Comprendre comment calculer le tarif d'une nuit selon la saison. | Modifiée | Adaptation du calcul du coefficient saisonnier à la table saison et aux périodes définies dans le projet. | Test du 14 juillet avec un coefficient de 120 % et du 15 juillet avec un coefficient de 150 %. | `34f0ae7` |
| 9 | 15h18 | ChatGPT, GPT-6 | Comprendre comment afficher le détail du prix pour chaque nuit du séjour. | Gardée | Ajout de lignes de détail contenant la date, le prix de base, le coefficient saisonnier, le coefficient week-end et le prix de la nuit. | Vérification du détail et du total pour un séjour du 14/07/2027 au 17/07/2027. | `3f05997` |
| 10 | 14h19 | ChatGPT, GPT-6 | Comprendre comment appliquer une majoration de 20 % les vendredis et samedis. | Modifiée | Ajout du coefficient week-end de 120 % les vendredis et samedis, combiné au coefficient saisonnier. | Vérification du tarif du vendredi 16/07/2027 : saison haute à 150 % et week-end à 120 %. | `36a7d4d` |

| 11 | 14h20 | ChatGPT, GPT-6 | Comprendre comment déterminer la durée minimale d'un séjour selon les périodes. | Modifiée | Ajout de la validation R7 : 5 nuits pendant la période de Noël, 3 nuits si le séjour comprend une nuit de haute saison, sinon 1 nuit. | Tests : 1 nuit en basse saison acceptée, 2 nuits en haute saison refusées, 4 nuits pendant Noël refusées et 5 nuits pendant Noël acceptées. |






## Bilan personnel

1. L'IA a proposé <= pour le chevauchement. Je l'ai repéré avec le tableau fait à la main avant de coder : le cas « 10 → 14 et 14 → 16 » devait donner « pas de chevauchement ».

2. J'ai compris pourquoi la comparaison de textes au format AAAA-MM-JJ fonctionne pour les dates.

3. J'ai appris à utiliser intdiv(), array_merge(), self::, DateTimeImmutable et PHP_ROUND_HALF_UP dans le contexte du projet.

4. J'ai compris comment calculer le prix de chaque nuit en combinant le coefficient saisonnier et la majoration du week-end.

5. J'ai compris que la durée minimale dépend de la période traversée par le séjour, et pas uniquement de sa date d'arrivée.

6. Pour R14, j'ai compris que seule la nuit d'arrivée détermine la saison à prendre en compte pour l'annulation. Cette règle reste à implémenter et à vérifier avec R13 et R14.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.