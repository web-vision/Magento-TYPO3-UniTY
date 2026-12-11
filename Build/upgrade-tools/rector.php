<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\ValueObject\PhpVersion;
use Ssch\TYPO3Rector\Set\Typo3LevelSetList;

/**
 * Removes the TYPO3 v14 deprecations from the project's own packages. Run through
 * `Build/Scripts/runTests.sh -s rector`, with `-n` for a dry run.
 */
return RectorConfig::configure()
    ->withPaths([
        dirname(__DIR__, 2),
    ])
    ->withSkip([
        dirname(__DIR__, 2) . '/Build/upgrade-tools/vendor',
    ])
    ->withAutoloadPaths([
        dirname(__DIR__, 2) . '/.Build/vendor/autoload.php',
    ])
    ->withPhpVersion(PhpVersion::PHP_82)
    ->withSets([
        Typo3LevelSetList::UP_TO_TYPO3_14,
    ])
    ->withCache(
        cacheDirectory: __DIR__ . '/.cache/rector',
        containerCacheDirectory: __DIR__ . '/.cache/rector-container',
    );
