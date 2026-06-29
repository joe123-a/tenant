<?php

use app\assets\RentFlowAsset;
use yii\bootstrap5\Html;

RentFlowAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | RentFlow Tenant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php $this->head() ?>
</head>
<body class="rf-app rf-portal">
<?php $this->beginBody() ?>

<div class="rf-layout">
    <?= $this->render('@app/views/layouts/partials/rf-portal-sidebar') ?>
    <div class="rf-main">
        <?= $this->render('@app/views/layouts/partials/rf-pjax-shell', ['content' => $content]) ?>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
