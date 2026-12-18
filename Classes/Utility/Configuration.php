<?php

namespace WebVision\WvT3unity\Utility;

use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManager;

/**
 * This class provides some helper functions for configuration values.
 */
class Configuration extends ConfigurationManager
{
    /**
     * @param int|null $pageType
     * @param string|null $unityType
     *
     * @return bool
     */
    public static function isMagentoContent($pageType = null, $unityType = null)
    {
        if ($pageType === null) {
            $routingAttribute = $GLOBALS['TYPO3_REQUEST']->getAttribute('routing');
            if ($routingAttribute instanceof PageArguments) {
                $pageType = $routingAttribute->getPageType();
            } else {
                return false;
            }
        }

        $unityTypes = [
            'Head',
            'Page',
            'Column',
            'Element',
            'Menu',
        ];

        if ($unityType !== null && in_array($unityType, $unityTypes)) {
            $unityTypes = [$unityType];
        }

        $unityTypeNums = [];
        foreach ($unityTypes as $unityType) {
            if (($config = $GLOBALS['TYPO3_REQUEST']->getAttribute('frontend.typoscript')->getSetupArray()['Unity' . $unityType . '.']['typeNum']) !== null) {
                $unityTypeNums[] = $config;
            }
        }

        return in_array($pageType, $unityTypeNums);
    }
}
