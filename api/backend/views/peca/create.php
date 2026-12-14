<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Peca $model */

$this->title = 'Nova peça';
$this->params['breadcrumbs'][] = ['label' => 'Peças', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="peca-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
