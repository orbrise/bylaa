<?php
// One-time script to generate embedded CSV PHP files. Run: php database/seeders/data/make_embedded.php

$base = __DIR__;

foreach (['cities' => 'cities.csv', 'areas' => 'areas.csv'] as $name => $csvFile) {
    $path = $base . '/' . $csvFile;
    if (!is_file($path)) {
        echo "Skip {$csvFile}: not found\n";
        continue;
    }
    $csv = file_get_contents($path);
    $delim = strtoupper($name) . 'EMBED';
    $php = "<?php\n// Embedded data for " . $name . " seeder (no CSV file needed on live).\nreturn <<<'{$delim}'\n{$csv}\n{$delim}\n;\n";
    $outPath = $base . '/' . $name . '_embedded.php';
    file_put_contents($outPath, $php);
    echo "Written " . $outPath . " (" . strlen($csv) . " bytes)\n";
}
