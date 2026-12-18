<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

final class Disponibilite
{
    private const STATUT_CONFIRME = 'CONFIRMEE';

    public static function chevauchent(string $arrivee1, string $depart1, string $arrivee2, string $depart2): bool
    {
        self::verifierSejour($arrivee1, $depart1);
        self::verifierSejour($arrivee2, $depart2);
        return $arrivee1 < $depart2 && $arrivee2 < $depart1;
    }

    public static function reservationsEnConflit(
        PDO $db,
        int $bungalowId,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): array {
        self::verifierSejour($arrivee, $depart);
        $requete = $db->prepare(
            'SELECT * FROM reservation
             WHERE bungalow_id = :bungalow
               AND statut = :statut
               AND arrivee < :depart
               AND depart > :arrivee
               AND (:ignorer IS NULL OR id <> :ignorer)
             ORDER BY arrivee'
        );
        $requete->execute([
            'bungalow' => $bungalowId,
            'statut' => self::STATUT_CONFIRME,
            'arrivee' => $arrivee,
            'depart' => $depart,
            'ignorer' => $ignorerReservation,
        ]);
        return $requete->fetchAll();
    }

    public static function fermeturesEnConflit(PDO $db, int $bungalowId, string $arrivee, string $depart): array
    {
        self::verifierSejour($arrivee, $depart);
        $requete = $db->prepare(
            'SELECT * FROM fermeture
             WHERE bungalow_id = :bungalow
               AND debut < :depart
               AND fin > :arrivee
             ORDER BY debut'
        );
        $requete->execute([
            'bungalow' => $bungalowId,
            'arrivee' => $arrivee,
            'depart' => $depart,
        ]);
        return $requete->fetchAll();
    }

    public static function estLibre(
        PDO $db,
        int $bungalowId,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        return self::reservationsEnConflit($db, $bungalowId, $arrivee, $depart, $ignorerReservation) === []
            && self::fermeturesEnConflit($db, $bungalowId, $arrivee, $depart) === [];
    }

    public static function nuitsBloquees(PDO $db, int $bungalowId, string $arrivee, string $depart): array
    {
        $bloquees = [];
        foreach (self::reservationsEnConflit($db, $bungalowId, $arrivee, $depart) as $r) {
            $bloquees = array_merge($bloquees, self::nuitsCommunes($arrivee, $depart, $r['arrivee'], $r['depart']));
        }
        foreach (self::fermeturesEnConflit($db, $bungalowId, $arrivee, $depart) as $f) {
            $bloquees = array_merge($bloquees, self::nuitsCommunes($arrivee, $depart, $f['debut'], $f['fin']));
        }
        $bloquees = array_values(array_unique($bloquees));
        sort($bloquees);
        return $bloquees;
    }

    private static function nuitsCommunes(string $arrivee1, string $depart1, string $arrivee2, string $depart2): array
    {
        $debut = max($arrivee1, $arrivee2);
        $fin = min($depart1, $depart2);
        return $debut < $fin ? Dates::nuits($debut, $fin) : [];
    }

    private static function verifierSejour(string $arrivee, string $depart): void
    {
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            throw new InvalidArgumentException("Date invalide : $arrivee → $depart");
        }
        if ($depart <= $arrivee) {
            throw new InvalidArgumentException("Le départ doit être après l'arrivée : $arrivee → $depart");
        }
    }
}