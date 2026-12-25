<?php

namespace App\Security;

use RuntimeException;

final class BannedIpList
{
    /**
     * Addresses normalized with inet_ntop, keyed for isset().
     *
     * @return array<string, true>
     */
    public static function fromFile(string $path): array
    {
        if (! is_file($path)) {
            return [];
        }

        $ips = [];

        foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            $key = self::key($line);

            if ($key === null) {
                throw new RuntimeException("banned-ips.txt: invalid IP [{$line}]");
            }

            $ips[$key] = true;
        }

        return $ips;
    }

    public static function matches(?string $ip): bool
    {
        $key = self::key($ip);

        return $key !== null && isset(config('banned.ips')[$key]);
    }

    public static function key(?string $ip): ?string
    {
        if ($ip === null || $ip === '') {
            return null;
        }

        $packed = inet_pton($ip);

        return $packed === false ? null : inet_ntop($packed);
    }
}
