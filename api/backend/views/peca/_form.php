<?php

use common\models\Carro;
use common\models\Categoria;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Peca $model */
/** @var yii\widgets\ActiveForm $form */

$categorias = ArrayHelper::map(Categoria::find()->orderBy('nome')->all(), 'id', 'nome');
$carros = ArrayHelper::map(Carro::find()->orderBy(['marca' => SORT_ASC, 'modelo' => SORT_ASC])->all(), 'id', 'descricao');
?>

<div class="peca-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">
        <div class="col-md-8">
            <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'categoria_id')->dropDownList($categorias, ['prompt' => 'Escolher...']) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?= $form->field($model, 'marca')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-4">
            <?= $form->field($model, 'referencia')->textInput(['maxlength' => true, 'placeholder' => 'PG-00000']) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'preco')->textInput(['type' => 'number', 'step' => '0.01', 'min' => 0]) ?>
        </div>
        <div class="col-md-2">
            <?= $form->field($model, 'stock')->textInput(['type' => 'number', 'min' => 0]) ?>
        </div>
    </div>

    <?= $form->field($model, 'descricao')->textarea(['rows' => 3]) ?>

    <?php if ($model->foto !== null): ?>
        <p><?= Html::img($model->getFotoUrl(), ['style' => 'max-height:120px']) ?></p>
    <?php endif; ?>
    <?= $form->field($model, 'ficheiroFoto')->fileInput(['accept' => 'image/*']) ?>

    <?= $form->field($model, 'carrosIds')->checkboxList($carros, [
        'itemOptions' => ['labelOptions' => ['class' => 'd-block']],
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
