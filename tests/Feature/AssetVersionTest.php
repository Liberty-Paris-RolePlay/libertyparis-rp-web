<?php

namespace Tests\Feature;

use Tests\TestCase;

class AssetVersionTest extends TestCase
{
    public function test_only_local_styles_and_scripts_use_content_hashes(): void
    {
        foreach (['libertyparis/navigation.css', 'libertyparis/servers.js'] as $file) {
            $hash = hash_file('sha256', public_path('assets/'.$file));
            $this->assertStringEndsWith('/assets/'.$file.'?v='.$hash, asset($file.'?v=3'));
            $this->assertSame(asset($file), asset($file.'?v=3'));
            $this->assertStringEndsWith('?locale=fr', asset($file.'?locale=fr'));
        }
        $this->assertStringEndsWith('?v=3', asset('missing.css?v=3'));
    }

    public function test_aurora_has_one_main_landmark(): void
    {
        foreach (['home', 'layouts/app'] as $view) {
            $html = file_get_contents(resource_path('themes/aurora/views/'.$view.'.blade.php'));
            $this->assertSame(1, substr_count($html, '<main '));
            $this->assertSame(1, substr_count($html, '</main>'));
        }
    }
}
