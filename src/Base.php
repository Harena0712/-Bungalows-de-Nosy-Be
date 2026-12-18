<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Connexion SQLite fournie aux étudiants. */
final class Base
{
    private const RACINE = __DIR__ . '/..';

    /** Base de l'application (fichier data/bungalows.sqlite), créée avec les données de démonstration au premier appel. */
    public static function ouvrir(): PDO
    {
        $chemin = self::RACINE . '/data/bungalows.sqlite';
        $nouvelle = !file_exists($chemin);
        $db = self::connexion('sqlite:' . $chemin);
        if ($nouvelle) {
            $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
            $db->exec(file_get_contents(self::RACINE . '/seed.sql'));
        }
        self::assurerReglesRemise($db);
        return $db;
    }

    /** Base vide en mémoire, avec le schéma seulement : sert aux tests. */
    public static function enMemoire(): PDO
    {
        $db = self::connexion('sqlite::memory:');
        $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
        self::assurerReglesRemise($db);
        return $db;
    }

    private static function connexion(string $dsn): PDO
    {
        $db = new PDO($dsn);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        return $db;
    }

    private static function assurerReglesRemise(PDO $db): void
    {
        $db->exec(
            "CREATE TABLE IF NOT EXISTS regle_remise (
                categorie TEXT NOT NULL CHECK (categorie IN ('LONGUE_DUREE', 'FIDELITE')),
                seuil INTEGER NOT NULL CHECK (seuil > 0),
                pourcentage INTEGER NOT NULL CHECK (pourcentage BETWEEN 0 AND 100),
                PRIMARY KEY (categorie, seuil)
            )"
        );

        $requete = $db->prepare(
            'INSERT OR IGNORE INTO regle_remise (categorie, seuil, pourcentage)
             VALUES (:categorie, :seuil, :pourcentage)'
        );
        foreach ([
            ['LONGUE_DUREE', 7, 10],
            ['LONGUE_DUREE', 14, 15],
            ['FIDELITE', 2, 5],
            ['FIDELITE', 5, 8],
        ] as [$categorie, $seuil, $pourcentage]) {
            $requete->execute([
                'categorie' => $categorie,
                'seuil' => $seuil,
                'pourcentage' => $pourcentage,
            ]);
        }
    }
}
