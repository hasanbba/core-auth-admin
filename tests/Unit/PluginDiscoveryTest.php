<?php

namespace Tests\Unit;

use App\Plugins\PluginDiscovery;
use PHPUnit\Framework\TestCase;

class PluginDiscoveryTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        parent::setUp();

        $this->root = sys_get_temp_dir().DIRECTORY_SEPARATOR.'psd-plugins-'.bin2hex(random_bytes(6));
        mkdir($this->root);
    }

    protected function tearDown(): void
    {
        $this->removeTree($this->root);

        parent::tearDown();
    }

    private function writePlugin(string $folder, string $contents): void
    {
        mkdir($this->root.DIRECTORY_SEPARATOR.$folder);
        file_put_contents($this->root.DIRECTORY_SEPARATOR.$folder.DIRECTORY_SEPARATOR.'plugin.json', $contents);
    }

    private function removeTree(string $path): void
    {
        if (! is_dir($path)) {
            return;
        }

        foreach (array_diff(scandir($path), ['.', '..']) as $item) {
            $child = $path.DIRECTORY_SEPARATOR.$item;
            is_dir($child) && ! is_link($child) ? $this->removeTree($child) : unlink($child);
        }

        rmdir($path);
    }

    public function test_missing_root_returns_no_plugins(): void
    {
        $this->assertSame([], (new PluginDiscovery($this->root.'-missing'))->discover());
    }

    public function test_valid_manifest_is_listed_as_valid(): void
    {
        $this->writePlugin('branch-manager', json_encode([
            'key' => 'branch-manager',
            'name' => 'Branch manager',
            'version' => '1.2.0',
            'description' => 'Manages branches.',
        ]));

        $entries = (new PluginDiscovery($this->root))->discover();

        $this->assertCount(1, $entries);
        $this->assertTrue($entries[0]['valid']);
        $this->assertSame([], $entries[0]['errors']);
        $this->assertSame('Branch manager', $entries[0]['name']);
        $this->assertSame('1.2.0', $entries[0]['version']);
    }

    public function test_key_must_match_folder_name(): void
    {
        $this->writePlugin('folder-name', json_encode(['key' => 'other-key', 'name' => 'X', 'version' => '1.0.0']));

        $entry = (new PluginDiscovery($this->root))->discover()[0];

        $this->assertFalse($entry['valid']);
        $this->assertContains('The key must match the folder name.', $entry['errors']);
    }

    public function test_unknown_fields_are_rejected(): void
    {
        $this->writePlugin('strict-plugin', json_encode([
            'key' => 'strict-plugin',
            'name' => 'Strict',
            'version' => '1.0.0',
            'entry' => 'run.php',
        ]));

        $entry = (new PluginDiscovery($this->root))->discover()[0];

        $this->assertFalse($entry['valid']);
        $this->assertContains('Unknown field: entry.', $entry['errors']);
    }

    public function test_bad_version_and_invalid_json_are_reported(): void
    {
        $this->writePlugin('bad-version', json_encode(['key' => 'bad-version', 'name' => 'Bad', 'version' => 'v1']));
        $this->writePlugin('broken-json', '{not json');

        $entries = (new PluginDiscovery($this->root))->discover();

        $byFolder = [];
        foreach ($entries as $entry) {
            $byFolder[$entry['folder']] = $entry;
        }

        $this->assertContains('The version must use the form 1.2.3.', $byFolder['bad-version']['errors']);
        $this->assertSame(['The manifest is not valid JSON.'], $byFolder['broken-json']['errors']);
        $this->assertFalse($byFolder['broken-json']['valid']);
    }

    public function test_folders_without_manifest_are_skipped(): void
    {
        mkdir($this->root.DIRECTORY_SEPARATOR.'no-manifest');
        $this->writePlugin('has-manifest', json_encode(['key' => 'has-manifest', 'name' => 'Has', 'version' => '1.0.0']));

        $entries = (new PluginDiscovery($this->root))->discover();

        $this->assertCount(1, $entries);
        $this->assertSame('has-manifest', $entries[0]['folder']);
    }

    public function test_discovery_does_not_execute_plugin_code(): void
    {
        $marker = $this->root.DIRECTORY_SEPARATOR.'executed.marker';
        $this->writePlugin('code-plugin', json_encode(['key' => 'code-plugin', 'name' => 'Code', 'version' => '1.0.0']));
        file_put_contents($this->root.DIRECTORY_SEPARATOR.'code-plugin'.DIRECTORY_SEPARATOR.'boot.php', '<?php file_put_contents('.var_export($marker, true).', "x");');

        (new PluginDiscovery($this->root))->discover();

        $this->assertFileDoesNotExist($marker);
    }

    public function test_oversized_manifest_is_rejected_without_being_read_fully(): void
    {
        $this->writePlugin('huge', str_repeat(' ', PluginDiscovery::MAX_MANIFEST_BYTES + 1));

        $entry = (new PluginDiscovery($this->root))->discover()[0];

        $this->assertFalse($entry['valid']);
        $this->assertSame(['The manifest is larger than 64 KB.'], $entry['errors']);
    }

    public function test_provided_home_view_inside_views_folder_is_accepted(): void
    {
        $errors = PluginDiscovery::validate('demo-plugin', $this->manifest([
            'provides' => ['home' => 'views/home.blade.php'],
        ]));

        $this->assertSame([], $errors);
    }

    public function test_provided_home_view_outside_views_folder_is_rejected(): void
    {
        $errors = PluginDiscovery::validate('demo-plugin', $this->manifest([
            'provides' => ['home' => '../home.blade.php'],
        ]));

        $this->assertSame(['The home view must be views/<name>.blade.php.'], $errors);
    }

    public function test_unknown_provided_contract_and_non_object_provides_are_rejected(): void
    {
        $unknown = PluginDiscovery::validate('demo-plugin', $this->manifest([
            'provides' => ['footer' => 'views/footer.blade.php'],
        ]));
        $this->assertSame(['Unknown provided contract: footer.'], $unknown);

        $notObject = PluginDiscovery::validate('demo-plugin', $this->manifest([
            'provides' => ['views/home.blade.php'],
        ]));
        $this->assertSame(['The provides field must be an object.'], $notObject);
    }

    /** @param  array<string, mixed>  $extra */
    private function manifest(array $extra): array
    {
        return array_merge([
            'key' => 'demo-plugin',
            'name' => 'Demo plugin',
            'version' => '1.0.0',
        ], $extra);
    }
}
