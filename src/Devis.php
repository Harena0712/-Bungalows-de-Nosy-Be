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
}