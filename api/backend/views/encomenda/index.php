<?php

use common\models\Encomenda;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\EncomendaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Encomendas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="encomenda-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p class="text-muted">As encomendas são feitas pelos clientes na app. Aqui só se muda o estado.</p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'id',
                'label' => 'N.º',
            ],
            [
                'attribute' => 'user_id',
                'value' => 'user.nome',
                'filter' => false,
            ],
            'data:datetime',
            'localidade',
            [
                'attribute' => 'pagamento',
                'value' => 'pagamentoTexto',
                'filter' => Encomenda::PAGAMENTOS,
            ],
            'total:currency',
            [
                'attribute' => 'estado',
                'value' => 'estadoTexto',
                'filter' => Encomenda::ESTADOS,
            ],
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {update}',
                'urlCreator' => function ($action, Encomenda $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
