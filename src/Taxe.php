<?php
declare(strict_types=1);

namespace Bungalows;

final class Taxe
{
    private const TARIF_ADULTE_NUIT = 2000;
    private const NUITS_TAXEES_MAX = 7;

    public static function montant(int $adultes, int $nuits): int
    {
        return self::TARIF_ADULTE_NUIT * $adultes * min($nuits, self::NUITS_TAXEES_MAX);
    }
}