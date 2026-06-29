<?php

use app\widgets\Alert;
use yii\widgets\Pjax;

/**
 * @var string $content Main view content
 */

Pjax::begin([
    'id' => 'rf-pjax-container',
    'timeout' => 15000,
    'enablePushState' => true,
    'enableReplaceState' => false,
    'scrollTo' => 0,
    'linkSelector' => implode(', ', [
        '#rf-pjax-container a:not([data-pjax="0"]):not([target="_blank"]):not([href^="#"]):not([href^="mailto:"])',
        '#rfNavList a:not([data-pjax="0"])',
        '.rf-sidebar-brand a.rf-logo',
    ]),
    'formSelector' => '#rf-pjax-container form:not([data-pjax="0"])',
    'options' => ['class' => 'rf-pjax-container'],
]);
?>

<?= $this->render('rf-topbar') ?>

<main class="rf-content">
    <?= Alert::widget() ?>
    <?= $content ?>
</main>

<?php Pjax::end() ?>
