<?php

(function () {
    // Exclude cHash validation for certain parameters
    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] = [
        'uid', 'entry-level', 'layout',
    ];
})();
