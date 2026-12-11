<?php

declare(strict_types=1);

use a9f\Fractor\Configuration\FractorConfiguration;
use a9f\Typo3Fractor\Set\Typo3LevelSetList;

/**
 * Removes the TYPO3 v14 deprecations from the TypoScript, FlexForms, Fluid templates and YAML of the project's
 * own packages. Run through `Build/Scripts/runTests.sh -s fractor`, with `-n` for a dry run.
 */
return FractorConfiguration::configure()
    ->withPaths([
        dirname(__DIR__, 2),
    ])
    ->withSkip([
        dirname(__DIR__, 2) . '/Build/upgrade-tools/vendor',
        dirname(__DIR__, 2) . '/.Build/vendor',
        '*.xlf',
    ])
    ->withSets([
        Typo3LevelSetList::UP_TO_TYPO3_14,
    ])
    ->withCache(
        cacheDirectory: __DIR__ . '/.cache/fractor',
        containerCacheDirectory: __DIR__ . '/.cache/fractor-container',
    );
