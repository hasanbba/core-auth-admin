<?php

namespace Tests\Unit;

use App\Plugins\PluginPackageException;
use App\Plugins\PluginStaging;
use PHPUnit\Framework\TestCase;

class PluginStagingTest extends TestCase
{
    private string $root;

    private string $archive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-staging-'.bin2hex(random_bytes(6));
        mkdir($this->root);

        $this->archive = tempnam(sys_get_temp_dir(), 'psd-staged-');
        file_put_contents($this->archive, 'verified archive bytes');
    }

    protected function tearDown(): void
    {
        if (isset($this->archive)) {
            @unlink($this->archive);
        }

        if (isset($this->root) && is_dir($this->root)) {
            foreach (glob($this->root.DIRECTORY_SEPARATOR.'*', GLOB_ONLYDIR) ?: [] as $dir) {
                @unlink($dir.DIRECTORY_SEPARATOR.'package.zip');
                @unlink($dir.DIRECTORY_SEPARATOR.'meta.json');
                @rmdir($dir);
            }
            @rmdir($this->root);
        }

        parent::tearDown();
    }

    private function digest(): string
    {
        return hash_file('sha256', $this->archive);
    }

    /** Writes a staged folder with an explicit age, for cleanup tests. */
    private function stagedFolder(string $id, int $stagedAt): string
    {
        $dir = $this->root.DIRECTORY_SEPARATOR.$id;
        mkdir($dir);
        file_put_contents($dir.DIRECTORY_SEPARATOR.'package.zip', 'x');
        file_put_contents($dir.DIRECTORY_SEPARATOR.'meta.json', json_encode(['staged_at' => $stagedAt]));

        return $dir;
    }

    public function test_verified_archive_is_copied_into_a_private_folder(): void
    {
        $id = (new PluginStaging($this->root))->stage($this->archive, $this->digest(), ['key' => 'branch-tools']);

        $this->assertMatchesRegularExpression('/^[0-9a-f]{32}$/', $id);

        $copy = $this->root.DIRECTORY_SEPARATOR.$id.DIRECTORY_SEPARATOR.'package.zip';
        $this->assertFileExists($copy);
        $this->assertSame($this->digest(), hash_file('sha256', $copy));

        $meta = json_decode(file_get_contents($this->root.DIRECTORY_SEPARATOR.$id.DIRECTORY_SEPARATOR.'meta.json'), true);
        $this->assertSame('branch-tools', $meta['key']);
        $this->assertSame($this->digest(), $meta['digest']);
    }

    public function test_archive_that_changed_after_verification_is_not_staged(): void
    {
        $digest = $this->digest();
        file_put_contents($this->archive, 'swapped after verification');

        $this->expectException(PluginPackageException::class);

        (new PluginStaging($this->root))->stage($this->archive, $digest, []);
    }

    public function test_cleanup_removes_only_old_staged_folders(): void
    {
        $old = $this->stagedFolder(str_repeat('a', 32), time() - 7200);
        $recent = $this->stagedFolder(str_repeat('b', 32), time());

        $removed = (new PluginStaging($this->root))->cleanup(3600);

        $this->assertSame(1, $removed);
        $this->assertDirectoryDoesNotExist($old);
        $this->assertDirectoryExists($recent);
    }

    public function test_cleanup_ignores_folders_that_are_not_staging_ids(): void
    {
        $unrelated = $this->root.DIRECTORY_SEPARATOR.'keep-me';
        mkdir($unrelated);
        file_put_contents($unrelated.DIRECTORY_SEPARATOR.'notes.txt', 'data');

        (new PluginStaging($this->root))->cleanup(0);

        $this->assertFileExists($unrelated.DIRECTORY_SEPARATOR.'notes.txt');
        @unlink($unrelated.DIRECTORY_SEPARATOR.'notes.txt');
        @rmdir($unrelated);
    }

    public function test_cleanup_on_missing_root_is_a_no_op(): void
    {
        $this->assertSame(0, (new PluginStaging($this->root.'-missing'))->cleanup(0));
    }
}
