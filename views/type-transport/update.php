<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\TypeTransport $model */

$this->title = 'Обновить вид траспорта: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Виды транспорта', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Обновить';
?>
<div class="type-transport-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
