<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Peca $model */

$this->title = 'Editar peça: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Peças', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->nome, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="peca-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
