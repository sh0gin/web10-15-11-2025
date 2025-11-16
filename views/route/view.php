<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Route $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Маршруты', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="route-view">


    <p>
        <?= Html::a('Обновить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'number',
            'users_in_day',
            'count_stop',
            'count_cars',
            [
                'attribute' => 'Название транспорта',
                'value' => $model->typeTransport->title,
            ],
            [
                'attribute' => 'Средняя скорость(км/ч)',
                'value' => $model->typeTransport->average_speed,
            ],
            [
                'attribute' => 'Количество машин такого типа',
                'value' => $model->typeTransport->count_car,
            ],
            [
                'attribute' => 'Стоимость',
                'value' => $model->typeTransport->cost,
            ],
            [
                'attribute' => 'Начало пути',
                'value' => $model->way->start,
            ],
            [
                'attribute' => 'Конец пути',
                'value' =>  $model->way->end,
            ],
            [
                'attribute' => 'Длина пути(км)',
                'value' => $model->way->length,
            ],
        ],
    ]) ?>

</div>
