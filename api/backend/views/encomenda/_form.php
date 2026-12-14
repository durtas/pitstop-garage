<?php

use common\models\Encomenda;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Encomenda $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="encomenda-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'estado')->dropDownList(Encomenda::ESTADOS) ?>
    <p class="text-muted">Se a encomenda passar a cancelada, o stock das peças volta a ser reposto.</p>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
