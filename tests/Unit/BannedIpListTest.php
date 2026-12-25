<?php

namespace Tests\Unit;

use App\Security\BannedIpList;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class BannedIpListTest extends TestCase
{
    public function test_skips_comments_and_normalizes_addresses(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'ban');
        file_put_contents($path, "# comment\n\n2001:0db8::1\n203.0.113.10\n");

        try {
            $this->assertSame([
                '2001:db8::1' => true,
                '203.0.113.10' => true,
            ], BannedIpList::fromFile($path));
        } finally {
            unlink($path);
        }
    }

    public function test_rejects_an_invalid_address(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'ban');
        file_put_contents($path, "not-an-ip\n");

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('invalid IP [not-an-ip]');

        try {
            BannedIpList::fromFile($path);
        } finally {
            unlink($path);
        }
    }

    public function test_returns_an_empty_list_when_the_file_is_missing(): void
    {
        $this->assertSame([], BannedIpList::fromFile(sys_get_temp_dir().'/banned-ips-missing-'.uniqid()));
    }
}
