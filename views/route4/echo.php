<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var app\models\Route $model */
/** @var yii\web\View $this */


?>
<div class="route-update">

    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        'title',
        'cost',
    ],
]) ?>
<div>
    <?= Html::a('Экспорт', ['/route4/view'], ['class' => 'btn btn-primary p-1']) ?>
</div>

</div>
