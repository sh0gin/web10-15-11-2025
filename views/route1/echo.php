<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var app\models\Route $model */
/** @var yii\web\View $this */


?>
<div class="route-update">

    <span>Самый верхний вариант - самый быстрый</span>
    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'title',
        'number',
        'way',
        'average_speed'
    ],
]) ?>
<div>
    <?= Html::a('Экспорт', ['/route1/view', 'id' => $id], ['class' => 'btn btn-primary p-1']) ?>
</div>

</div>
