<?php

/** @var yii\web\View $this */
/** @var int $numPecas */
/** @var common\models\Peca[] $pecasStockBaixo */
/** @var int $numPendentes */
/** @var int $numClientes */
/** @var common\models\Encomenda[] $ultimasEncomendas */

use yii\helpers\Html;

$this->title = 'Resumo';
?>
<div class="site-index">

    <h1 class="mb-4">Olá, <?= Html::encode(Yii::$app->user->identity->nome) ?></h1>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary">Peças no catálogo</div>
                    <div class="fs-2 fw-bold"><?= $numPecas ?></div>
                    <?= Html::a('Ver peças', ['peca/index']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary">Encomendas pendentes</div>
                    <div class="fs-2 fw-bold"><?= $numPendentes ?></div>
                    <?= Html::a('Ver encomendas', ['encomenda/index', 'EncomendaSearch[estado]' => 'pendente']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-body-secondary">Clientes registados</div>
                    <div class="fs-2 fw-bold"><?= $numClientes ?></div>
                    <?= Html::a('Ver clientes', ['cliente/index']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <h2 class="h5">Últimas encomendas</h2>
            <table class="table table-sm">
                <?php foreach ($ultimasEncomendas as $encomenda): ?>
                    <tr>
                        <td><?= Html::a('N.º ' . $encomenda->id, ['encomenda/view', 'id' => $encomenda->id]) ?></td>
                        <td><?= Html::encode($encomenda->user->nome) ?></td>
                        <td><?= Yii::$app->formatter->asDate($encomenda->data) ?></td>
                        <td class="text-end"><?= Yii::$app->formatter->asCurrency($encomenda->total) ?></td>
                        <td><?= Html::encode($encomenda->getEstadoTexto()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="col-md-6">
            <h2 class="h5">Peças com pouco stock (menos de 5)</h2>
            <?php if (empty($pecasStockBaixo)): ?>
                <p class="text-body-secondary">Nenhuma.</p>
            <?php else: ?>
                <table class="table table-sm">
                    <?php foreach ($pecasStockBaixo as $peca): ?>
                        <tr>
                            <td><?= Html::a(Html::encode($peca->nome), ['peca/update', 'id' => $peca->id]) ?></td>
                            <td><?= Html::encode($peca->referencia) ?></td>
                            <td class="text-end text-danger fw-bold"><?= $peca->stock ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>
