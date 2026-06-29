<?php

namespace app\modules\portal;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\portal\controllers';
    public $defaultRoute = 'dashboard';
    public $layout = 'main';

    public function init()
    {
        parent::init();
    }
}
