<?php

namespace Tests\Unit;

use App\Plugins\PluginPackageException;
use App\Plugins\PluginPackageVerifier;
use PHPUnit\Framework\TestCase;
use Tests\Support\PluginPackageBuilder;

class PluginPackageVerifierTest extends TestCase
{
    private string $zipPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->zipPath = tempnam(sys_get_temp_dir(), 'psd-pkg-');
    }

    protected function tearDown(): void
    {
        @unlink($this->zipPath);

        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $options  package options, see PluginPackageBuilder
     * @param  array<string, mixed>  $limitOverrides
     */
    private function verifyPackage(array $options = [], array $limitOverrides = []): array
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, $options)['publicKey'];
        $publisher = $options['publisher'] ?? 'acme';

        $limits = array_merge([
            'max_files' => 500,
            'max_expanded_bytes' => 60 * 1024 * 1024,
            'max_depth' => 8,
        ], $limitOverrides);

        return (new PluginPackageVerifier([$publisher => $publicKey], $limits))->verify($this->zipPath);
    }

    private function assertRejected(string $message, array $options = [], array $limitOverrides = []): void
    {
        try {
            $this->verifyPackage($options, $limitOverrides);
            $this->fail('The package was accepted but should have been rejected.');
        } catch (PluginPackageException $exception) {
            $this->assertSame($message, $exception->getMessage());
        }
    }

    public function test_correctly_signed_package_is_verified(): void
    {
        $report = $this->verifyPackage();

        $this->assertSame('branch-tools', $report['key']);
        $this->assertSame('1.0.0', $report['version']);
        $this->assertSame('acme', $report['publisher']);
        $this->assertSame(2, $report['files']);
        $this->assertGreaterThan(0, $report['bytes']);
    }

    public function test_signature_from_an_untrusted_key_is_rejected(): void
    {
        $otherSecret = sodium_crypto_sign_secretkey(sodium_crypto_sign_keypair());

        $this->assertRejected('The inventory signature is invalid.', ['secret' => $otherSecret]);
    }

    public function test_publisher_missing_from_trust_store_is_rejected(): void
    {
        $publicKey = PluginPackageBuilder::build($this->zipPath, ['publisher' => 'stranger'])['publicKey'];

        try {
            (new PluginPackageVerifier(['acme' => $publicKey], [
                'max_files' => 500, 'max_expanded_bytes' => 1000000, 'max_depth' => 8,
            ]))->verify($this->zipPath);
            $this->fail('Unknown publisher was accepted.');
        } catch (PluginPackageException $exception) {
            $this->assertSame('The publisher is not in the trust store.', $exception->getMessage());
        }
    }

    public function test_file_content_that_differs_from_inventory_is_rejected(): void
    {
        $this->assertRejected('A file does not match its inventory hash.', [
            'zipOverrides' => ['src/Main.php' => '<?php // tampered'],
        ]);
    }

    public function test_undeclared_file_in_archive_is_rejected(): void
    {
        $this->assertRejected('The package contents do not match its inventory.', [
            'undeclared' => ['src/Extra.php' => '<?php // extra'],
        ]);
    }

    public function test_path_traversal_is_rejected(): void
    {
        $this->assertRejected('The package contains a path that is not allowed.', [
            'files' => ['../escape.php' => '<?php // escape'],
        ]);
    }

    public function test_symbolic_link_entry_is_rejected(): void
    {
        $this->assertRejected('The package contains a symbolic link.', ['symlink' => true]);
    }

    public function test_blocked_file_type_is_rejected(): void
    {
        $this->assertRejected('The package contains a file type that is not allowed.', [
            'files' => ['bin/run.sh' => 'echo hi'],
        ]);
    }

    public function test_package_over_file_limit_is_rejected(): void
    {
        $this->assertRejected('The package contains too many files.', [], ['max_files' => 1]);
    }

    public function test_package_over_size_limit_is_rejected(): void
    {
        $this->assertRejected('The package expands beyond the allowed size.', [], ['max_expanded_bytes' => 10]);
    }

    public function test_manifest_version_must_match_inventory(): void
    {
        // The builder writes the same version to both, so change only the manifest inside the archive.
        $this->assertRejected('The inventory does not match the manifest.', [
            'zipOverrides' => [
                'plugin.json' => json_encode(['key' => 'branch-tools', 'name' => 'Branch tools', 'version' => '9.9.9']),
            ],
        ]);
    }

    public function test_non_zip_file_is_rejected(): void
    {
        file_put_contents($this->zipPath, 'this is not a zip');

        try {
            (new PluginPackageVerifier([], [
                'max_files' => 500, 'max_expanded_bytes' => 1000000, 'max_depth' => 8,
            ]))->verify($this->zipPath);
            $this->fail('Non-ZIP file was accepted.');
        } catch (PluginPackageException $exception) {
            $this->assertSame('The file is not a readable ZIP archive.', $exception->getMessage());
        }
    }
}
