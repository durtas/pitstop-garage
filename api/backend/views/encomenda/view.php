<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Encomenda $model */

$this->title = 'Encomenda n.º ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="encomenda-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Alterar estado', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'user.nome:text:Cliente',
            'user.email:email:Email',
            'data:datetime',
            'estadoTexto:text:Estado',
            [
                'label' => 'Morada',
                'value' => $model->morada . ', ' . $model->codigo_postal . ' ' . $model->localidade,
            ],
            'pagamentoTexto:text:Pagamento',
            'portes:currency',
            'total:currency',
        ],
    ]) ?>

    <h2 class="h4 mt-4">Peças</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Referência</th>
                <th>Peça</th>
                <th class="text-end">Quantidade</th>
                <th class="text-end">Preço unitário</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($model->encomendaLinhas as $linha): ?>
                <tr>
                    <td><?= Html::encode($linha->peca->referencia) ?></td>
                    <td><?= Html::encode($linha->peca->nome) ?></td>
                    <td class="text-end"><?= $linha->quantidade ?></td>
                    <td class="text-end"><?= Yii::$app->formatter->asCurrency($linha->preco_unitario) ?></td>
                    <td class="text-end"><?= Yii::$app->formatter->asCurrency($linha->quantidade * $linha->preco_unitario) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
