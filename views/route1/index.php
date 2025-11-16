<?php

use app\models\Route;
use app\models\Way;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
use yii\widgets\Pjax;
/** @var yii\web\View $this */
/** @var app\models\RouteSeacrh $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Routes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="route-index">

    <?php $form = ActiveForm::begin([
        'id' => 'first-form'
            ]); ?>

            <?= $form->field($model, 'choise')->dropDownList(Way::find()->select(["CONCAT(start, ' - ', end)"])->indexBy('id')->column(), ['prompt' => 'Выберите подходящее']) ?>



            <div class="form-group">
                <div>
                    <?= Html::submitButton('Просмотреть', ['class' => 'btn btn-primary', 'name' => 'login-button']) ?>
                </div>
            </div>

            <?php ActiveForm::end(); ?>

</div>
