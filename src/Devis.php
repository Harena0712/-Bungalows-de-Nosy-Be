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
}