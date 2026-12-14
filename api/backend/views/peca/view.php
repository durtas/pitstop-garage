<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Peca $model */

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Peças', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="peca-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Apagar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tens a certeza que queres apagar?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?php if ($model->foto !== null): ?>
        <p><?= Html::img($model->getFotoUrl(), ['style' => 'max-height:200px']) ?></p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'referencia',
            'nome',
            'marca',
            'categoria.nome:text:Categoria',
            'descricao:ntext',
            'preco:currency',
            'stock',
            [
                'label' => 'Média das avaliações',
                'value' => $model->getMediaEstrelas() === null ? 'Sem avaliações' : $model->getMediaEstrelas() . ' estrelas',
            ],
            [
                'label' => 'Carros compatíveis',
                'format' => 'html',
                'value' => implode('<br>', array_map(function ($carro) {
                    return Html::encode($carro->descricao);
                }, $model->carros)) ?: 'Nenhum',
            ],
        ],
    ]) ?>

</div>
