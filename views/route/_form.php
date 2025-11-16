<?php

use app\models\TypeTransport;
use app\models\Way;
use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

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

    <?= $form->field($model, 'type_transport_id')->dropDownList(TypeTransport::find()->select('title')->indexBy('id')->column(), ['prompt' => 'Выберите подходящее']) ?>

    <?= $form->field($model, 'way_id')->dropDownList(Way::find()->select(["CONCAT(start, ' - ', end)"])->indexBy('id')->column(), ['prompt' => 'Выберите подходящее']) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
