<?php

/**
 * @link https://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license https://www.yiiframework.com/license/
 */

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Main application asset bundle.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web/web';
    public $css = [
        'vendors/typicons.font/font/typicons.css',
        'vendors/css/vendor.bundle.base.css',
        'css/vertical-layout-light/style.css',
        'css/site.css',
    ];
    public $js = [
        'vendors/js/vendor.bundle.base.js',
        'vendors/progressbar.js/progressbar.min.js',
        'vendors/chart.js/Chart.min.js',
        'js/off-canvas.js',
        'js/hoverable-collapse.js',
        'js/template.js',
        'js/settings.js',
        'js/todolist.js',
        'js/dashboard.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
        'yii\bootstrap5\BootstrapPluginAsset',
    ];
}




