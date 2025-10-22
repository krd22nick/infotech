<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

?>

<div class="subscription-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'phone')->textInput([
        'maxlength' => 11,
        'placeholder' => 'например 89991112233',
        'oninput' => 'this.value = this.value.replace(/[^0-9]/g, \'\').slice(0, 11);'
    ]) ?>

    <?= $form->field($model, 'author_id')->dropDownList(ArrayHelper::map($authors, 'id', 'full_name')) ?>

    <div class="form-group">
        <?= Html::submitButton('Subscribe', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>