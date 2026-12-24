<?php

namespace App\Security;

final class IgnoredVisitUserAgent
{
    public static function matches(?string $userAgent): bool
    {
        $userAgent = is_string($userAgent) ? trim($userAgent) : '';

        if ($userAgent === '') {
            return (bool) config('visits.ignore_empty_user_agent', true);
        }

        $haystack = strtolower($userAgent);

        foreach (config('visits.ignored_user_agent_patterns', []) as $pattern) {
            $pattern = strtolower(trim((string) $pattern));

            if ($pattern !== '' && str_contains($haystack, $pattern)) {
                return true;
            }
        }

        return false;
    }
}
