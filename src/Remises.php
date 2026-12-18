<?php
declare(strict_types=1);

namespace Bungalows;

final class Remises
{
    public static function pourcentageLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }
}