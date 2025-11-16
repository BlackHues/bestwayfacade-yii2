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
        'styles/navbar.css',
        'styles/footer.css',
        'styles/main.css',
    ];
    public $js = [
        'javascript/navbar.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
    ];
}

