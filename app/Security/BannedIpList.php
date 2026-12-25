<?php

namespace App\Security;

use RuntimeException;

final class BannedIpList
{
    /**
     * @return array{ips: array<string, true>, cidrs: list<string>}
     */
    public static function fromFile(string $path): array
    {
        $ips = [];
        $cidrs = [];

        if (! is_file($path)) {
            return ['ips' => $ips, 'cidrs' => $cidrs];
        }

        foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (str_contains($line, '/')) {
                $cidr = self::normalizeCidr($line);

                if ($cidr === null) {
                    throw new RuntimeException("banned-ips.txt: invalid IP [{$line}]");
                }

                $cidrs[] = $cidr;

                continue;
            }

            $key = self::key($line);

            if ($key === null) {
                throw new RuntimeException("banned-ips.txt: invalid IP [{$line}]");
            }

            $ips[$key] = true;
        }

        return ['ips' => $ips, 'cidrs' => $cidrs];
    }

    public static function matches(?string $ip): bool
    {
        $key = self::key($ip);

        if ($key === null) {
            return false;
        }

        if (isset(config('banned.ips')[$key])) {
            return true;
        }

        foreach (config('banned.cidrs', []) as $cidr) {
            if (is_string($cidr) && self::inCidr($key, $cidr)) {
                return true;
            }
        }

        return false;
    }

    public static function key(?string $ip): ?string
    {
        if ($ip === null || $ip === '') {
            return null;
        }

        $packed = inet_pton($ip);

        return $packed === false ? null : inet_ntop($packed);
    }

    public static function normalizeCidr(string $cidr): ?string
    {
        $parts = explode('/', $cidr, 2);

        if (count($parts) !== 2 || ! ctype_digit($parts[1])) {
            return null;
        }

        $network = self::key($parts[0]);

        if ($network === null) {
            return null;
        }

        $prefix = (int) $parts[1];
        $max = str_contains($network, ':') ? 128 : 32;

        if ($prefix < 0 || $prefix > $max) {
            return null;
        }

        return $network.'/'.$prefix;
    }

    public static function inCidr(string $ip, string $cidr): bool
    {
        $normalized = self::normalizeCidr($cidr);
        $address = self::key($ip);

        if ($normalized === null || $address === null) {
            return false;
        }

        [$network, $prefix] = explode('/', $normalized, 2);
        $prefix = (int) $prefix;
        $ipPacked = inet_pton($address);
        $networkPacked = inet_pton($network);

        if ($ipPacked === false || $networkPacked === false || strlen($ipPacked) !== strlen($networkPacked)) {
            return false;
        }

        $bytes = intdiv($prefix, 8);
        $bits = $prefix % 8;

        if ($bytes > 0 && substr($ipPacked, 0, $bytes) !== substr($networkPacked, 0, $bytes)) {
            return false;
        }

        if ($bits === 0) {
            return true;
        }

        $mask = (0xFF << (8 - $bits)) & 0xFF;

        return (ord($ipPacked[$bytes]) & $mask) === (ord($networkPacked[$bytes]) & $mask);
    }
}
