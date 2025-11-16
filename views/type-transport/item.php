<?php

use yii\helpers\Html;
?>
<div class="border p-2 m-2">
    <div>
        Название: <?=  $model->title ?>
    </div>
    <div>
        Средняя скорость: <?=  $model->average_speed ?>
    </div>
    <div>
        Количество машин: <?=  $model->count_car ?>
    </div>
    <div>
        Стоимость: <?=  $model->cost ?>
    </div>

    <?=  Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-1']) ?> 
</div>