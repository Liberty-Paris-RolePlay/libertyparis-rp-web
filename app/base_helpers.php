<?php

use Azuriom\Azuriom;

/*
|--------------------------------------------------------------------------
| Base helpers
|--------------------------------------------------------------------------
|
| Here is where are registered the helpers that should override a Laravel
| helper because this file is load before the entire framework.
|
*/

if (! function_exists('asset')) {
    /**
     * Generate an asset path for the application.
     */
    function asset(string $path, ?bool $secure = null): string
    {
        if (str_starts_with($path, 'assets/') || str_starts_with($path, 'build/assets/')) {
            return app('url')->asset($path, $secure);
        }

        // A release number alone does not invalidate independently edited theme assets.
        [$file, $version] = array_pad(explode('?', $path, 2), 2, '');
        if (preg_match('~^[\w./-]+\.(css|js)$~D', $file) && ! str_contains($file, '..')
            && ($version === '' || preg_match('/^v=?[\d.]+$/D', $version))) {
            $local = public_path('assets/'.$file);
            if (is_file($local) && is_readable($local)) {
                return app('url')->asset('assets/'.$file.'?v='.hash_file('sha256', $local), $secure);
            }
        }

        // Ignore if there is already a query string
        $query = str_contains($path, '?') ? '' : '?v'.Azuriom::version();

        return app('url')->asset('assets/'.$path.$query, $secure);
    }
}
