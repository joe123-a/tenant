<?php

namespace app\assets;

use yii\web\AssetBundle;

class LandingAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web/web';
    public $css = [
        'https://cdn.jsdelivr.net/npm/typicons.font@2.1.2/src/font/typicons.min.css',
        'css/landing.css',
    ];
    public $js = [
        'js/landing.js',
    ];
    public $depends = [];
}
