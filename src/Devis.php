<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis{

    //verifier date 
    public static function validerDates(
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
    public static function validerOccupation(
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
    public static function validerSejour(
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
    public static function validerDisponibilite(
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

        return [
            'erreurs' => [],
            'lignes' => [
                ['Durée du séjour', Dates::ecartJours($arrivee, $depart) . ' nuits'],
                ['Statut', 'Demande acceptable']
            ],
            'detail' => [],
            'reservable' => false
        ];
    }

    //R5 coefficient saison
    public static function coefficientSaison(PDO $db, string $date): int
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
}