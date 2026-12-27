<?php

namespace App\Support;

final class CambodianPhoneNumber
{
    private const PATTERN = '/^\+855[1-9]\d{7,8}$/';

    public static function normalize(?string $phoneNumber): ?string
    {
        if ($phoneNumber === null) {
            return null;
        }

        // Remove whitespace and hyphens for phone number
        $phoneNumber = preg_replace('/[\s-]+/', '', trim($phoneNumber));

        if ($phoneNumber === '') {
            return null;
        }

        if (str_starts_with($phoneNumber, '0')) {
            return '+855'.substr($phoneNumber, 1);
        }

        if (str_starts_with($phoneNumber, '855')) {
            return '+'.$phoneNumber;
        }

        return $phoneNumber;
    }

    public static function isValid(?string $phoneNumber): bool
    {
        return $phoneNumber !== null && preg_match(self::PATTERN, $phoneNumber) === 1;
    }

    public static function format(?string $phoneNumber): string
    {
        $normalized = self::normalize($phoneNumber);

        if (! self::isValid($normalized)) {
            return (string) $phoneNumber;
        }

        $localNumber = '0'.substr($normalized, 4);

        return substr($localNumber, 0, 3).' '.substr($localNumber, 3, 3).' '.substr($localNumber, 6);
    }
}
