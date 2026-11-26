<?php

namespace backend\modules\api\controllers;

use common\models\Peca;
use Yii;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;

class PecaController extends ActiveController
{
    public $modelClass = Peca::class;

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = [$this, 'listarPecas'];
        return $actions;
    }

    // GET api/pecas?carro_id=1&categoria_id=2&pesquisa=filtro
    public function listarPecas()
    {
        $pedido = Yii::$app->request;
        $query = Peca::find()->with('categoria')->orderBy('peca.nome');

        $carroId = $pedido->get('carro_id');
        if ($carroId) {
            $query->innerJoin('peca_carro', 'peca_carro.peca_id = peca.id')
                ->andWhere(['peca_carro.carro_id' => $carroId]);
        }

        $categoriaId = $pedido->get('categoria_id');
        if ($categoriaId) {
            $query->andWhere(['peca.categoria_id' => $categoriaId]);
        }

        $pesquisa = trim((string)$pedido->get('pesquisa', ''));
        if ($pesquisa !== '') {
            $query->andWhere(['or',
                ['like', 'peca.nome', $pesquisa],
                ['like', 'peca.referencia', $pesquisa],
                ['like', 'peca.marca', $pesquisa],
            ]);
        }

        return new ActiveDataProvider(['query' => $query, 'pagination' => false]);
    }
}
