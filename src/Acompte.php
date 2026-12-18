<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    private const POURCENTAGE = 30;
    private const JOURS_AVANT_ARRIVEE = 7;

    public static function montant(int $net, string $arrivee, string $jour): int
    {
        if (Dates::ecartJours($jour, $arrivee) < self::JOURS_AVANT_ARRIVEE) {
            return $net;
        }

        $acompte = intdiv($net * self::POURCENTAGE + 99999, 100000) * 1000;

        return min($acompte, $net);
    }
}