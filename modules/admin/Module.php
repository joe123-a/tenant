<?php

namespace app\modules\admin;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\admin\controllers';
    public $defaultRoute = 'dashboard';
    public $layout = 'main';

    public function init()
    {
        parent::init();
    }
}
