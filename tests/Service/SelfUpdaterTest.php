<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\SelfUpdater;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class SelfUpdaterTest extends TestCase
{
    private string $target;

    protected function setUp(): void
    {
        $dir = sys_get_temp_dir() . '/dh-test-' . bin2hex(random_bytes(6));
        mkdir($dir);
        $this->target = $dir . '/dh';
        file_put_contents($this->target, 'old');
        chmod($this->target, 0755);
    }

    protected function tearDown(): void
    {
        unlink($this->target);
        rmdir(dirname($this->target));
    }

    public function testReadsLatestRelease(): void
    {
        $release = $this->updater('new', hash('sha256', 'new'))->latestRelease();

        self::assertSame('9.0.0', $release['version']);
        self::assertSame(hash('sha256', 'new'), $release['sha256']);
    }

    public function testInstallReplacesTargetAndKeepsPermissions(): void
    {
        $updater = $this->updater('new', hash('sha256', 'new'));
        $updater->install($updater->latestRelease(), $this->target);

        self::assertSame('new', file_get_contents($this->target));
        clearstatcache();
        self::assertSame(0755, fileperms($this->target) & 0777);
    }

    public function testInstallKeepsTargetWhenDigestDiffers(): void
    {
        $updater = $this->updater('tampered', hash('sha256', 'new'));

        try {
            $updater->install($updater->latestRelease(), $this->target);
            self::fail('Expected a digest mismatch');
        } catch (RuntimeException) {
            self::assertSame('old', file_get_contents($this->target));
        }
    }

    private function updater(string $download, string $sha256): SelfUpdater
    {
        $json = (string) json_encode([
            'tag_name' => 'v9.0.0',
            'assets'   => [[
                'name'                 => 'dh.phar',
                'digest'               => "sha256:$sha256",
                'browser_download_url' => 'https://example.invalid/dh.phar',
            ]],
        ]);

        return new SelfUpdater(
            static fn (string $url): string => str_ends_with($url, '/latest') ? $json : $download
        );
    }
}
