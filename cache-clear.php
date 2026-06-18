<?php
// Emergency cache clear — hit this URL on the server to wipe all API cache files
// Usage: https://ikwatop50.tuqiohub.africa/cache-clear.php?key=ikwatop502026
define('CLEAR_KEY', 'ikwatop502026');

if (($_GET['key'] ?? '') !== CLEAR_KEY) {
    http_response_code(403);
    exit('Forbidden');
}

$cacheDir = __DIR__ . '/cache/api';
$files    = glob($cacheDir . '/*.json') ?: [];
$deleted  = 0;

foreach ($files as $f) {
    if (@unlink($f)) $deleted++;
}

header('Content-Type: text/plain');
echo "Cleared {$deleted} cache file(s) from {$cacheDir}\n";
echo "Done. Reload the site — nominees should now appear.\n";
