<?php

use common\models\Avaliacao;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\AvaliacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="avaliacao-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <p class="text-muted">As avaliações são escritas pelos clientes na app. Aqui podem ser apagadas, se tiverem conteúdo impróprio.</p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'peca_id',
                'value' => 'peca.nome',
                'filter' => false,
            ],
            [
                'attribute' => 'user_id',
                'value' => 'user.nome',
                'filter' => false,
            ],
            [
                'attribute' => 'estrelas',
                'filter' => [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5],
            ],
            'comentario:ntext',
            'data:datetime',
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {delete}',
                'urlCreator' => function ($action, Avaliacao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
