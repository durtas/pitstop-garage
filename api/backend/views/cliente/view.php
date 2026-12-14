<?php

use common\models\Encomenda;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$encomendas = Encomenda::find()->where(['user_id' => $model->id])->orderBy(['data' => SORT_DESC])->all();
?>
<div class="cliente-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'nome',
            'email:email',
            'telefone',
            'nif',
            [
                'attribute' => 'created_at',
                'label' => 'Registado em',
                'format' => 'datetime',
            ],
        ],
    ]) ?>

    <h2 class="h4 mt-4">Encomendas</h2>
    <?php if (empty($encomendas)): ?>
        <p class="text-muted">Ainda não fez encomendas.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($encomendas as $encomenda): ?>
                <li>
                    <?= Html::a('N.º ' . $encomenda->id, ['encomenda/view', 'id' => $encomenda->id]) ?>
                    · <?= Yii::$app->formatter->asDate($encomenda->data) ?>
                    · <?= Yii::$app->formatter->asCurrency($encomenda->total) ?>
                    · <?= Html::encode($encomenda->getEstadoTexto()) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>
