<?php

namespace app\widgets;

use yii\bootstrap5\LinkPager;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * Professional data table for RentFlow admin & portal lists.
 */
class RentFlowGrid extends GridView
{
    public $options = ['class' => 'rf-datatable'];

    public $tableOptions = ['class' => 'table table-sm rf-table mb-0'];

    public $headerRowOptions = ['class' => 'rf-table-head-row'];

    public $filterModel = null;

    public $filterRowOptions = ['class' => 'rf-table-filter-row'];

    public $rowOptions = ['class' => 'rf-table-body-row'];

    public $layout = "<div class=\"rf-table-wrap\">{items}</div>\n<div class=\"rf-datatable-footer\">{summary}{pager}</div>";

    public $summary = 'Showing <strong>{begin}&ndash;{end}</strong> of <strong>{totalCount}</strong>';

    public $summaryOptions = ['class' => 'rf-datatable-summary'];

    public $emptyText = 'No records found';

    public $emptyTextOptions = ['class' => 'rf-table-empty'];

    public $pager = [
        'class' => LinkPager::class,
        'options' => ['class' => 'pagination rf-pagination mb-0 justify-content-end'],
        'linkContainerOptions' => ['class' => 'page-item'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledListItemSubTagOptions' => ['tag' => 'a', 'class' => 'page-link'],
        'maxButtonCount' => 5,
    ];

    public function renderEmpty()
    {
        if ($this->emptyText === false) {
            return '';
        }

        return Html::tag('div', Html::tag('div',
            '<i class="typcn typcn-folder-open"></i><p>' . Html::encode($this->emptyText) . '</p>',
            ['class' => 'rf-table-empty-inner']
        ), ['class' => 'rf-table-empty-wrap']);
    }
}
