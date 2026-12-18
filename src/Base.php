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
        self::assurerSaisons($db);
        return $db;
    }

    /** Base vide en mémoire, avec le schéma seulement : sert aux tests. */
    public static function enMemoire(): PDO
    {
        $db = self::connexion('sqlite::memory:');
        $db->exec(file_get_contents(self::RACINE . '/schema.sql'));
        self::assurerReglesRemise($db);
        self::assurerSaisons($db);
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

    private static function assurerSaisons(PDO $db): void
    {
        $db->exec(
            'CREATE TABLE IF NOT EXISTS saison (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nom TEXT NOT NULL,
                debut TEXT NOT NULL,
                fin TEXT NOT NULL,
                coefficient INTEGER NOT NULL
            )'
        );

        $requete = $db->prepare(
            'INSERT INTO saison (nom, debut, fin, coefficient)
             SELECT :nom, :debut, :fin, :coefficient
             WHERE NOT EXISTS (
                 SELECT 1 FROM saison WHERE nom = :nom AND debut = :debut AND fin = :fin
             )'
        );
        foreach ([
            ['Haute', '07-15', '09-15', 150],
            ['Haute', '12-15', '01-05', 150],
            ['Moyenne', '05-01', '07-14', 120],
            ['Moyenne', '09-16', '11-30', 120],
            ['Basse', '01-06', '04-30', 100],
            ['Basse', '12-01', '12-14', 100],
        ] as [$nom, $debut, $fin, $coefficient]) {
            $requete->execute([
                'nom' => $nom,
                'debut' => $debut,
                'fin' => $fin,
                'coefficient' => $coefficient,
            ]);
        }
    }
}
