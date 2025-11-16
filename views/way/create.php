<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Way $model */

$this->title = 'Создать направление';
$this->params['breadcrumbs'][] = ['label' => 'Направление', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="way-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
