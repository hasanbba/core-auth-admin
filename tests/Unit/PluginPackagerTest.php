<?php

namespace Tests\Unit;

use App\Plugins\PluginPackageException;
use App\Plugins\PluginPackager;
use App\Plugins\PluginPackageVerifier;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use ZipArchive;

class PluginPackagerTest extends TestCase
{
    private const PUBLISHER = 'unit-test-publisher';

    private const LIMITS = [
        'max_upload_kilobytes' => 20480,
        'max_expanded_bytes' => 60 * 1024 * 1024,
        'max_files' => 500,
        'max_depth' => 8,
    ];

    private string $root;

    private string $secret;

    private string $public;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-packager-'.bin2hex(random_bytes(6));
        mkdir($this->root.DIRECTORY_SEPARATOR.'demo-plugin'.DIRECTORY_SEPARATOR.'views', 0777, true);

        $pair = sodium_crypto_sign_keypair();
        $this->secret = base64_encode(sodium_crypto_sign_secretkey($pair));
        $this->public = base64_encode(sodium_crypto_sign_publickey($pair));

        $folder = $this->root.DIRECTORY_SEPARATOR.'demo-plugin';
        file_put_contents($folder.DIRECTORY_SEPARATOR.'plugin.json', json_encode([
            'key' => 'demo-plugin',
            'name' => 'Demo plugin',
            'version' => '1.0.0',
            'provides' => ['home' => 'views/home.blade.php'],
        ]));
        file_put_contents($folder.DIRECTORY_SEPARATOR.'views'.DIRECTORY_SEPARATOR.'home.blade.php', '<h1>Demo</h1>');
    }

    protected function tearDown(): void
    {
        $this->removeTree($this->root);

        parent::tearDown();
    }

    public function test_signed_package_passes_the_same_verifier_used_for_upload(): void
    {
        $verifier = new PluginPackageVerifier([self::PUBLISHER => $this->public], self::LIMITS);

        $zip = $this->package($verifier);

        $this->assertFileExists($zip);
        $this->assertSame($this->root.DIRECTORY_SEPARATOR.'demo-plugin-1.0.0.zip', $zip);
        $report = $verifier->verify($zip);
        $this->assertSame('1.0.0', $report['version']);
    }

    public function test_altered_file_inside_the_package_is_rejected(): void
    {
        $verifier = new PluginPackageVerifier([self::PUBLISHER => $this->public], self::LIMITS);
        $zip = $this->package($verifier);

        $archive = new ZipArchive();
        $archive->open($zip);
        $archive->addFromString('views/home.blade.php', '<h1>Tampered</h1>');
        $archive->close();

        $this->expectException(PluginPackageException::class);
        $verifier->verify($zip);
    }

    public function test_publisher_missing_from_the_trust_store_is_refused_at_packaging(): void
    {
        $verifier = new PluginPackageVerifier([], self::LIMITS);

        $this->expectException(RuntimeException::class);
        $this->package($verifier);
    }

    private function package(PluginPackageVerifier $verifier): string
    {
        return (new PluginPackager($verifier))->package(
            $this->root.DIRECTORY_SEPARATOR.'demo-plugin',
            self::PUBLISHER,
            $this->secret,
            $this->root,
        );
    }

    private function removeTree(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        foreach (array_diff(scandir($path), ['.', '..']) as $item) {
            $child = $path.DIRECTORY_SEPARATOR.$item;
            is_dir($child) ? $this->removeTree($child) : unlink($child);
        }

        rmdir($path);
    }
}
