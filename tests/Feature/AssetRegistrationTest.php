<?php

/**
 * Setiap aset yang dipanggil @vite() di Blade harus ada berkasnya dan terdaftar di vite.config.js.
 * (Test HTTP memakai withoutVite sehingga kesalahan ini tidak terlihat di tempat lain.)
 */
it('registers every vite asset referenced by views in vite.config.js and on disk', function () {
    $config = file_get_contents(base_path('vite.config.js'));
    $assets = [];
    $dirs = array_merge([resource_path('views')], glob(app_path('Modules/*/Resources/views')));
    $files = [];
    foreach ($dirs as $dir) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir)) as $f) {
            $files[] = $f;
        }
    }
    foreach ($files as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }
        preg_match_all("#(?:resources|app/Modules/[A-Za-z]+/Resources)/(?:css|js)/[A-Za-z0-9_./-]+\.(?:css|js)#", file_get_contents($file->getPathname()), $m);
        foreach ($m[0] as $a) {
            $assets[$a][] = str_replace(base_path().'/', '', $file->getPathname());
        }
    }

    expect($assets)->not->toBeEmpty();
    foreach ($assets as $asset => $usedIn) {
        expect(file_exists(base_path($asset)))->toBeTrue("{$asset} dipakai di {$usedIn[0]} tetapi berkasnya tidak ada");
        expect(str_contains($config, "'{$asset}'"))->toBeTrue("{$asset} dipakai di {$usedIn[0]} tetapi belum terdaftar di vite.config.js");
    }
});
