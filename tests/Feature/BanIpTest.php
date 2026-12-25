<?php

namespace Tests\Feature;

use Tests\TestCase;

class BanIpTest extends TestCase
{
    public function test_rejects_a_banned_address(): void
    {
        config(['banned.ips' => ['127.0.0.1' => true]]);

        $this->get('/')->assertForbidden();
    }

    public function test_allows_an_address_that_is_not_banned(): void
    {
        config(['banned.ips' => ['203.0.113.10' => true]]);

        $this->get('/')->assertOk();
    }

    public function test_rejects_an_address_inside_a_banned_cidr_range(): void
    {
        config([
            'banned.ips' => [],
            'banned.cidrs' => ['127.0.0.0/24'],
        ]);

        $this->get('/')->assertForbidden();
    }
}
