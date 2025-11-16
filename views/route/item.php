<?php

use yii\helpers\Html;
?>
<div class="border p-2 m-2">



    <div>
        Номер маршрута: <?=  $model->number ?>
    </div>
    <div>
        Пассажиров в день: <?=  $model->users_in_day ?>
    </div>
    <div>
        Количество остановок: <?=  $model->count_stop ?>
    </div>
    <div>
        Количество машин: <?=  $model->count_cars ?>
    </div>
    <div>
        Название транспорта: <?=  $model->typeTransport->title ?>
    </div>
    <div>
        Средняя скорость(км/ч): <?=  $model->typeTransport->average_speed ?>
    </div>
    <div>
        Количество машин такого типа: <?=  $model->typeTransport->count_car ?>
    </div>
    <div>
        Стоимость: <?=  $model->typeTransport->cost ?>
    </div>
    <div>
        Начало пути: <?=  $model->way->start ?>
    </div>
    <div>
        Конец пути: <?=  $model->way->end ?>
    </div>
    <div>
        Длина пути(км): <?=  $model->way->length ?>
    </div>


    <?=  Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-1']) ?> 
</div>