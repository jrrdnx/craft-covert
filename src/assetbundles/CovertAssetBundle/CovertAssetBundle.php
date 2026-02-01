<?php

namespace jrrdnx\covert\assetbundles\CovertAssetBundle;

use craft\web\AssetBundle;
use craft\web\assets\cp\CpAsset;

class CovertAssetBundle extends AssetBundle
{
    // Public Methods
    // =========================================================================

    /**
     * Initializes the bundle.
     */
    public function init()
    {
        // define the path that your publishable resources live
        $this->sourcePath = "@jrrdnx/covert/assetbundles/CovertAssetBundle/dist";

        // define the dependencies
        $this->depends = [
            CpAsset::class,
        ];

        // define the relative path to CSS/JS files that should be registered with the page
        // when this asset bundle is registered
        $this->js = [
            'js/Covert.js',
        ];

        $this->css = [
            'css/Covert.css',
        ];

        parent::init();
    }
}
