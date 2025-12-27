<?php

namespace App\Services;

use Illuminate\Support\Str;

class IbanGeneratorService
{
    public static function generate(string $currency): string
    {
        $countryCode = 'LB'; // fixed prefix for Lebanon (you can change it)
        $randomPart = strtoupper(Str::random(10)); // random letters/numbers
        $iban = $countryCode . substr(md5(uniqid()), 0, 4) . $randomPart . $currency;
        return substr($iban, 0, 20);
    }
}

