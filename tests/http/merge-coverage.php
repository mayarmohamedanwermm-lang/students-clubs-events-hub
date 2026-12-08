<?php
require __DIR__ . '/../../vendor/autoload.php';
$coverage = require $argv[1];
$files = glob($argv[2].'/*.cov');
if (!$files) { throw new RuntimeException('No HTTP coverage files were generated'); }
foreach ($files as $file) {
    $request = unserialize(file_get_contents($file));
    if (!$request instanceof \SebastianBergmann\CodeCoverage\CodeCoverage) {
        throw new RuntimeException('Invalid coverage file');
    }
    $coverage->merge($request);
}
$covered = $total = 0;
foreach ($coverage->getData()->lineCoverage() as $lines) {
    foreach ($lines as $tests) {
        if ($tests === null) { continue; }
        ++$total;
        if (count($tests) > 0) { ++$covered; }
    }
}
if (!$total) { throw new RuntimeException('No executable lines'); }
$percent = 100*$covered/$total;
printf("Combined Code Coverage: Lines: %.2f%% (%d/%d) from PHPUnit and %d HTTP requests\n", $percent,$covered,$total,count($files));
(new \SebastianBergmann\CodeCoverage\Report\Html\Facade)->process($coverage, $argv[3]);
if ($percent < 80) {
    fwrite(STDERR, "Coverage is below the required 80%.\n");
    exit(1);
}
