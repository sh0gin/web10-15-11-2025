<?php

use yii\helpers\Html;
?>
<div class="border p-2 m-2">
    <div>
        Начало: <?=  $model->start ?>
    </div>
    <div>
        Конец: <?=  $model->end ?>
    </div>
    <div>
        Длина: <?=  $model->length ?>
    </div>


    <?=  Html::a('Просмотр', ['view', 'id' => $model->id], ['class' => 'btn btn-primary p-1']) ?> 
</div>