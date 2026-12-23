<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocalizedRouteCacheTest extends TestCase
{
    protected function setUp(): void
    {
        $this->clearTranslatedRouteCacheFiles();

        parent::setUp();
    }

    protected function tearDown(): void
    {
        try {
            if ($this->app) {
                $this->artisan('route:trans:clear');
            }
        } finally {
            $this->clearTranslatedRouteCacheFiles();
            parent::tearDown();
        }
    }

    public function test_locale_pages_load_without_route_cache(): void
    {
        foreach ($this->localePaths() as $path) {
            $this->assertSame(200, $this->httpStatus($path), $path);
        }
    }

    public function test_translated_route_cache_keeps_locale_routes_available(): void
    {
        $this->artisan('route:trans:cache')->assertSuccessful();

        $this->assertFileExists(base_path('bootstrap/cache/routes-v7.php'));
        $this->assertFileExists(base_path('bootstrap/cache/routes-v7_es.php'));
        $this->assertFileExists(base_path('bootstrap/cache/routes-v7_ru.php'));

        foreach ($this->localePaths() as $path) {
            $this->assertSame(200, $this->httpStatus($path), $path);
        }
    }

    /**
     * @return list<string>
     */
    private function localePaths(): array
    {
        return [
            '/',
            '/es',
            '/ru',
            '/blog',
            '/es/blog',
            '/ru/blog',
            '/rates',
            '/es/rates',
            '/ru/rates',
        ];
    }

    private function httpStatus(string $uri): int
    {
        $script = base_path('tests/Support/http_status.php');
        $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg($script).' '.escapeshellarg($uri);

        $output = [];
        exec($command, $output, $exitCode);

        $this->assertSame(0, $exitCode, implode("\n", $output));

        return (int) ($output[0] ?? 0);
    }

    private function clearTranslatedRouteCacheFiles(): void
    {
        foreach (glob(dirname(__DIR__, 2).'/bootstrap/cache/routes-v7*.php') ?: [] as $file) {
            @unlink($file);
        }
    }
}
