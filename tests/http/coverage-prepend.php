<?php

require_once __DIR__ . '/../../vendor/autoload.php';

$root = dirname(__DIR__, 2);

$filter = new \SebastianBergmann\CodeCoverage\Filter();

foreach (['includes', 'public', 'config'] as $directory) {

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            $root . '/' . $directory,
            FilesystemIterator::SKIP_DOTS
        )
    );

    foreach ($iterator as $file) {

        if (!$file->isFile()) {
            continue;
        }

        if ($file->getExtension() !== 'php') {
            continue;
        }

        $path = $file->getPathname();

        if ($path === $root . '/config/database.example.php') {
            continue;
        }

        $filter->includeFile($path);
    }
}

$coverage = new \SebastianBergmann\CodeCoverage\CodeCoverage(
    (new \SebastianBergmann\CodeCoverage\Driver\Selector())
        ->forLineCoverage($filter),
    $filter
);

$coverage->start(
    'http-' . bin2hex(random_bytes(12))
);

register_shutdown_function(
    static function () use ($coverage): void {

        $coverage->stop();

        $file = getenv('CC_COVERAGE_DIR')
            . '/'
            . bin2hex(random_bytes(12))
            . '.cov';

        file_put_contents(
            $file,
            serialize($coverage),
            LOCK_EX
        );
    }
);