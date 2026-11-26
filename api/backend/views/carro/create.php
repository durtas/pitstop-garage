<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Carro $model */

$this->title = 'Novo carro';
$this->params['breadcrumbs'][] = ['label' => 'Carros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="carro-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
