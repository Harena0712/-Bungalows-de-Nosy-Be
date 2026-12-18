<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis{

    //verifier date 
    private static function validerDates(
        string $arrivee,
        string $depart,
        string $jour
    ): array{
        $erreurs = [];

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        $dateJour = Dates::lire($jour);

        if ($dateArrivee === null || $dateDepart === null || $dateJour === null) {
            $erreurs[] = "Les dates doivent être de vraies dates au format AAAA-MM-JJ.";
            return $erreurs;
        }

        if ($dateArrivee < $dateJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être antérieure à la date du jour.";
        }

        if ($dateDepart <= $dateArrivee) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        return $erreurs;

    }


    //verifie capacite bungalow
    private static function validerOccupation(
        PDO $db,
        int $idBungalow,
        int $adultes,
        int $enfants
    ): array {
        $erreurs = [];

        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        
        $requete->execute(['id' => $idBungalow]);

        $bungalow = $requete->fetch();

        if (!$bungalow) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";
            return $erreurs;
        }

        if ($adultes < 0 || $enfants < 0) {
            $erreurs[] = "Le nombre d'adultes et d'enfants ne peut pas être négatif.";
            return $erreurs;
        }

        $occupation = $adultes + intdiv($enfants + 1, 2);

        if ($occupation > (int) $bungalow['capacite']) {
            $erreurs[] = "La capacité maximale du bungalow est dépassée.";
        }

        return $erreurs;
    }

    //verifier condition sejour
    private static function validerSejour(
        string $arrivee,
        string $depart,
        int $adultes
    ): array {
        $erreurs = [];

        if ($adultes < 1) {
            $erreurs[] = "Le séjour doit comporter au moins un adulte.";
        }

        $nuits = Dates::ecartJours($arrivee, $depart);

        if ($nuits > 30) {
            $erreurs[] = "La durée maximale du séjour est de 30 nuits.";
        }

        return $erreurs;
    }

    //verifier disponibilite (reservations CONFIRMEE et periodes de fermeture)
    private static function validerDisponibilite(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart
    ): array {
        $erreurs = [];

        if (Disponibilite::estLibre($db, $idBungalow, $arrivee, $depart)) {
            return $erreurs;
        }

        if (Disponibilite::reservationsEnConflit($db, $idBungalow, $arrivee, $depart) !== []) {
            $erreurs[] = "Le bungalow est déjà réservé sur au moins une nuit du séjour.";
        }

        if (Disponibilite::fermeturesEnConflit($db, $idBungalow, $arrivee, $depart) !== []) {
            $erreurs[] = "Le bungalow est fermé sur au moins une nuit du séjour.";
        }

        $erreurs[] = "Nuits indisponibles : "
            . implode(', ', Disponibilite::nuitsBloquees($db, $idBungalow, $arrivee, $depart)) . ".";

        return $erreurs;
    }

    //R7 verifier durer sejour minimal
    private static function validerSejourMinimal(
        PDO $db,
        string $arrivee,
        string $depart
    ): array {
        $erreurs = [];

        $date = new \DateTimeImmutable($arrivee);
        $dateDepart = new \DateTimeImmutable($depart);

        $nuits = Dates::ecartJours($arrivee, $depart);

        $periodeNoel = false;
        $hauteSaison = false;

        // Examiner chaque nuit du séjour
        while ($date < $dateDepart) {

            $moisJour = $date->format('m-d');

            // Du 24 décembre au 1er janvier inclus
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $periodeNoel = true;
            }

            // Vérifier si la nuit est en haute saison
            $coefficient = self::coefficientSaison(
                $db,
                $date->format('Y-m-d')
            );

            if ($coefficient === 150) {
                $hauteSaison = true;
            }

            $date = $date->modify('+1 day');

            
        }

        // Déterminer la durée minimale
        if ($periodeNoel) {
            $minimum = 5;
        } elseif ($hauteSaison) {
            $minimum = 3;
        } else {
            $minimum = 1;
        }

        if ($nuits < $minimum) {
            $erreurs[] = "La durée minimale pour cette période est de $minimum nuits.";
        }

        return $erreurs;
    }

    //verifier R1, R2 , R4

    public static function calculer(array $saisie, string $jour): array{
        $db = Base::ouvrir();

        $arrivee = $saisie['arrivee'];
        $depart = $saisie['depart'];

        //verifier date d'abord
        $erreurs = self::validerDates($arrivee, $depart, $jour);

        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        //verifier les conditions
        $erreurs = array_merge(
            self::validerOccupation(
                $db,
                (int) $saisie['id_bungalow'],
                (int) $saisie['adultes'],
                (int) $saisie['enfants']
            ),
            self::validerSejour(
                $arrivee,
                $depart,
                (int) $saisie['adultes']
            ),
            self::validerDisponibilite(
                $db,
                (int) $saisie['id_bungalow'],
                $arrivee,
                $depart
            ),
            self::validerSejourMinimal(
                $db,
                $arrivee,
                $depart
            )
        );

        if (!empty($erreurs)) {
            return [
                'erreurs' => $erreurs,
                'lignes' => [],
                'detail' => [],
                'reservable' => false
            ];
        }

        //calcul tarif selon saison
        $tarifs = self::calculerPrixNuits(
            $db,
            (int) $saisie['id_bungalow'],
            $arrivee,
            $depart
        );


        return [
            'erreurs' => [],
            'lignes' => [
                ['Durée du séjour', Dates::ecartJours($arrivee, $depart) . ' nuits'],
                ['Total hébergement', number_format($tarifs['total'], 0, ',', ' ') . ' Ar']
            ],
            'detail' => $tarifs['lignes'],
            'reservable' => false
        ];
    }

    //R5 coefficient saison
    private static function coefficientSaison(PDO $db, string $date): int
    {
        $moisJour = substr($date, 5, 5);

        $requete = $db->prepare("
            SELECT coefficient
            FROM saison
            WHERE
                (
                    debut <= fin
                    AND :date BETWEEN debut AND fin
                )
                OR
                (
                    debut > fin
                    AND (:date2 >= debut OR :date3 <= fin)
                )
            LIMIT 1
        ");

        $requete->execute([
            'date' => $moisJour,
            'date2' => $moisJour,
            'date3' => $moisJour
        ]);

        $coefficient = $requete->fetchColumn();

        if ($coefficient === false) {
            throw new \RuntimeException("Aucune saison définie pour cette date.");
        }

        return (int) $coefficient;

    }


   //calcul prix chaque nuit
    private static function calculerPrixNuits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart
    ): array {
        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');

        $requete->execute(['id' => $idBungalow]);

        $prixBase = $requete->fetchColumn();

        if ($prixBase === false) {
            throw new \RuntimeException("Bungalow introuvable.");
        }

        $prixBase = (int) $prixBase;

        $lignes = [];
        $total = 0;

        $date = new \DateTimeImmutable($arrivee);
        $dateDepart = new \DateTimeImmutable($depart);


        while ($date < $dateDepart) {
            $dateNuit = $date->format('Y-m-d');

            $coefficient = self::coefficientSaison($db, $dateNuit);

            // R6 : majoration de 20 % le vendredi et le samedi
            $jourSemaine = (int) $date->format('N');

            // 5 = vendredi, 6 = samedi
            $coefficientWeekEnd = in_array($jourSemaine, [5, 6], true)
                ? 120
                : 100;

            $prixNuit = (int) round(
                $prixBase * $coefficient * $coefficientWeekEnd / 10000,
                0,
                PHP_ROUND_HALF_UP
            );

            $lignes[] = [
                'date' => $dateNuit,
                'prix_base' => $prixBase,
                'coefficient' => $coefficient,
                'coefficient_weekend' => $coefficientWeekEnd,
                'prix' => $prixNuit
            ];

            $total += $prixNuit;

            $date = $date->modify('+1 day');
        }

        return [
            'lignes' => $lignes,
            'total' => $total
        ];
    }

}