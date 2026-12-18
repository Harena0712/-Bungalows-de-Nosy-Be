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