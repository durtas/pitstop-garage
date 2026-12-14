<?php

namespace backend\modules\api\controllers;

use common\models\CarrinhoLinha;
use Yii;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class CarrinhoController extends ApiAutenticadoController
{
    protected function verbs()
    {
        return [
            'index' => ['GET'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
            'esvaziar' => ['DELETE'],
        ];
    }

    public function actionIndex()
    {
        $linhas = CarrinhoLinha::find()
            ->with('peca')
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy('id')
            ->all();

        $total = 0;
        $numArtigos = 0;
        foreach ($linhas as $linha) {
            $total += $linha->getSubtotal();
            $numArtigos += $linha->quantidade;
        }

        return [
            'linhas' => $linhas,
            'num_artigos' => $numArtigos,
            'total' => round($total, 2),
        ];
    }

    // adiciona uma peça; se já estiver no carrinho soma a quantidade
    public function actionCreate()
    {
        $pecaId = Yii::$app->request->post('peca_id');
        $quantidade = (int)Yii::$app->request->post('quantidade', 1);

        $linha = CarrinhoLinha::findOne(['user_id' => Yii::$app->user->id, 'peca_id' => $pecaId]);
        if ($linha === null) {
            $linha = new CarrinhoLinha();
            $linha->user_id = Yii::$app->user->id;
            $linha->peca_id = $pecaId;
            $linha->quantidade = $quantidade;
        } else {
            $linha->quantidade += $quantidade;
        }

        if ($linha->save()) {
            Yii::$app->response->statusCode = 201;
        }
        return $linha;
    }

    public function actionUpdate($id)
    {
        $linha = $this->encontrarDoCliente($id);
        $linha->quantidade = (int)Yii::$app->request->post('quantidade', $linha->quantidade);
        $linha->save();
        return $linha;
    }

    public function actionDelete($id)
    {
        $this->encontrarDoCliente($id)->delete();
        Yii::$app->response->statusCode = 204;
    }

    public function actionEsvaziar()
    {
        CarrinhoLinha::deleteAll(['user_id' => Yii::$app->user->id]);
        Yii::$app->response->statusCode = 204;
    }

    private function encontrarDoCliente($id)
    {
        $linha = CarrinhoLinha::findOne($id);
        if ($linha === null) {
            throw new NotFoundHttpException('Esta peça já não está no carrinho.');
        }
        if ($linha->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Este carrinho não é teu.');
        }
        return $linha;
    }
}
