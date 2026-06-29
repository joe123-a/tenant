<?php

namespace app\widgets\grid;

use yii\grid\ActionColumn as BaseActionColumn;
use yii\helpers\Html;

class ActionColumn extends BaseActionColumn
{
    public $header = '';

    public $contentOptions = ['class' => 'rf-actions-cell action-column'];

    public $headerOptions = ['class' => 'rf-actions-head action-column'];

    public $filterOptions = ['class' => 'action-column'];

    public $template = '{view} {update} {delete}';

    protected function initDefaultButtons()
    {
        $this->initDefaultButton('view', 'eye-outline');
        $this->initDefaultButton('update', 'pencil');
        $this->initDefaultButton('delete', 'trash', [
            'data-confirm' => 'Are you sure you want to delete this item?',
            'data-method' => 'post',
        ]);
    }

    protected function initDefaultButton($name, $iconName, $additionalOptions = [])
    {
        if (isset($this->buttons[$name]) || strpos($this->template, '{' . $name . '}') === false) {
            return;
        }

        $this->buttons[$name] = function ($url, $model, $key) use ($name, $iconName, $additionalOptions) {
            switch ($name) {
                case 'view':
                    $title = 'View';
                    break;
                case 'update':
                    $title = 'Edit';
                    break;
                case 'delete':
                    $title = 'Delete';
                    break;
                default:
                    $title = ucfirst($name);
            }

            $options = array_merge([
                'class' => 'rf-action-btn',
                'title' => $title,
                'aria-label' => $title,
            ], $additionalOptions, $this->buttonOptions);

            if ($name === 'delete') {
                $options['data-pjax'] = '0';
            }

            return Html::a('<i class="typcn typcn-' . $iconName . '"></i>', $url, $options);
        };
    }
}
