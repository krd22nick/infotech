<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Book $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $authors */
/** @var array $selectedAuthors */
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'year')->textInput(['oninput' => 'this.value = this.value.replace(/[^0-9]/g, \'\').slice(0, 4);']) ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'photo')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <label>Authors</label>
        <?= Html::dropDownList('authors[]', $selectedAuthors, ArrayHelper::map($authors, 'id', 'full_name'), ['multiple' => true, 'class' => 'form-control']) ?>
        <?php if ($model->hasErrors('author')): ?>
            <div class="text-danger"><?= Html::encode($model->getFirstError('author')) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
