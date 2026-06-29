<?php

namespace app\assets;

use yii\web\AssetBundle;

class RentFlowAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web/web';
    public $css = [
        'https://cdn.jsdelivr.net/npm/typicons.font@2.1.2/src/font/typicons.min.css',
        'css/rentflow.css',
    ];
    public $js = [
        'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js',
        'js/rentflow.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
        'yii\bootstrap5\BootstrapPluginAsset',
    ];
}
