<?php

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'styles/global.css',
        'styles/navbar.css',
        'styles/main.css',
        'styles/nova-pages.css',
        'styles/footer.css',
    ];
    public $js = [
        'javascript/navbar.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}

