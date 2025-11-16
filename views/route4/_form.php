<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Route $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="route-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'number')->textInput() ?>

    <?= $form->field($model, 'users_in_day')->textInput() ?>

    <?= $form->field($model, 'count_stop')->textInput() ?>

    <?= $form->field($model, 'count_cars')->textInput() ?>

    <?= $form->field($model, 'type_transport_id')->textInput() ?>

    <?= $form->field($model, 'way_id')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
