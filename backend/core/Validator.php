<?php
require_once __DIR__ . '/../config/config.php';

class Validator
{
    public static function champObligatoire($valeur): bool
    {
        return trim((string) $valeur) !== '';
    }

    public static function estNumeroCarte(string $numero): bool
    {
        return preg_match('/^[0-9]{' . LONGUEUR_NUMERO_CARTE . '}$/', $numero) === 1;
    }

    public static function estTelephone(string $telephone): bool
    {
        return preg_match('/^[0-9+ ]{8,15}$/', $telephone) === 1;
    }

    public static function estEntierPositif($valeur): bool
    {
        return filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;
    }

    public static function estDate(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}