<?php

use common\models\Carro;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\CarroSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Carros';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="carro-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Novo carro', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            [
                'attribute' => 'foto',
                'format' => 'raw',
                'filter' => false,
                'value' => function (Carro $model) {
                    return $model->foto === null ? '' : Html::img($model->getFotoUrl(), ['style' => 'height:48px']);
                },
            ],
            'marca',
            'modelo',
            'ano_inicio',
            'ano_fim',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Carro $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
