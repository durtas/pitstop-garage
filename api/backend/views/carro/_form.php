<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Carro $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="carro-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'marca')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'modelo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'ano_inicio')->textInput() ?>

    <?= $form->field($model, 'ano_fim')->textInput() ?>

    <?php if ($model->foto !== null): ?>
        <p><?= Html::img($model->getFotoUrl(), ['style' => 'max-height:120px']) ?></p>
    <?php endif; ?>
    <?= $form->field($model, 'ficheiroFoto')->fileInput(['accept' => 'image/*']) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
