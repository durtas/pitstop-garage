<?php

use common\models\Categoria;
use common\models\Peca;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\PecaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Peças';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="peca-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Nova peça', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'foto',
                'format' => 'raw',
                'filter' => false,
                'value' => function (Peca $model) {
                    return $model->foto === null ? '' : Html::img($model->getFotoUrl(), ['style' => 'height:48px']);
                },
            ],
            'referencia',
            'nome',
            'marca',
            [
                'attribute' => 'categoria_id',
                'value' => 'categoria.nome',
                'filter' => ArrayHelper::map(Categoria::find()->orderBy('nome')->all(), 'id', 'nome'),
            ],
            'preco:currency',
            [
                'attribute' => 'stock',
                'contentOptions' => function (Peca $model) {
                    return $model->stock < 5 ? ['class' => 'text-danger fw-bold'] : [];
                },
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Peca $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>

</div>
