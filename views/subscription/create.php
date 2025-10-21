<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

?>

<div class="subscription-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'phone')->textInput() ?>

    <?= $form->field($model, 'author_id')->dropDownList(ArrayHelper::map($authors, 'id', 'full_name')) ?>

    <div class="form-group">
        <?= Html::submitButton('Subscribe', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>