<?php

declare(strict_types=1);

namespace App\Service;

use Closure;
use RuntimeException;
use Throwable;

/**
 * Çalışan dh.phar dosyasını GitHub'daki son sürümle değiştirir.
 */
class SelfUpdater
{
    private const LATEST_URL = 'https://api.github.com/repos/bmericc/domainhunter/releases/latest';
    private const ASSET      = 'dh.phar';

    private readonly Closure $fetch;

    /** @param (callable(string): string)|null $fetch URL içeriğini döndürür */
    public function __construct(?callable $fetch = null)
    {
        $this->fetch = Closure::fromCallable($fetch ?? self::httpGet(...));
    }

    /** @return array{version: string, url: string, sha256: string} */
    public function latestRelease(): array
    {
        $release = json_decode(($this->fetch)(self::LATEST_URL), true);
        $version = ltrim((string) ($release['tag_name'] ?? ''), 'v');

        foreach ($release['assets'] ?? [] as $asset) {
            if ($version !== '' && ($asset['name'] ?? '') === self::ASSET) {
                $digest = (string) ($asset['digest'] ?? '');
                if (!str_starts_with($digest, 'sha256:')) {
                    throw new RuntimeException('Sürümde dh.phar için SHA-256 özeti yok.');
                }

                return [
                    'version' => $version,
                    'url'     => (string) $asset['browser_download_url'],
                    'sha256'  => substr($digest, 7),
                ];
            }
        }

        throw new RuntimeException('Son sürümde dh.phar bulunamadı.');
    }

    /**
     * İndirir, özetini doğrular ve hedef dosyanın yerine koyar.
     *
     * @param array{version: string, url: string, sha256: string} $release
     */
    public function install(array $release, string $target): void
    {
        $dir = dirname($target);
        if (!is_writable($dir)) {
            throw new RuntimeException("$dir dizinine yazılamıyor. Komutu sudo ile çalıştırın.");
        }

        $content = ($this->fetch)($release['url']);
        if (!hash_equals($release['sha256'], hash('sha256', $content))) {
            throw new RuntimeException('İndirilen dosyanın SHA-256 özeti uyuşmuyor; güncelleme yapılmadı.');
        }

        // Aynı dizine yazılır ki rename() atomik olsun
        $tmp = $dir . '/.dh-update-' . bin2hex(random_bytes(6)) . '.phar';
        try {
            if (file_put_contents($tmp, $content) !== strlen($content)) {
                throw new RuntimeException("$tmp yazılamadı.");
            }
            chmod($tmp, fileperms($target) & 0777);
            if (!rename($tmp, $target)) {
                throw new RuntimeException("$target değiştirilemedi.");
            }
        } finally {
            if (is_file($tmp)) {
                unlink($tmp);
            }
        }
    }

    private static function httpGet(string $url): string
    {
        $http = [
            'header'  => "User-Agent: domainhunter-self-update\r\n",
            'timeout' => 60,
        ];

        // PHP akışları https_proxy değişkenini kendiliğinden okumaz
        $proxy = parse_url((string) (getenv('https_proxy') ?: getenv('HTTPS_PROXY')));
        if (isset($proxy['host'], $proxy['port'])) {
            $http['proxy'] = "tcp://{$proxy['host']}:{$proxy['port']}";
        }

        try {
            $body = @file_get_contents($url, false, stream_context_create(['http' => $http]));
        } catch (Throwable) {
            $body = false;
        }
        if ($body === false) {
            $reason = error_get_last()['message'] ?? 'bilinmeyen hata';
            throw new RuntimeException("$url alınamadı: $reason");
        }

        return $body;
    }
}
