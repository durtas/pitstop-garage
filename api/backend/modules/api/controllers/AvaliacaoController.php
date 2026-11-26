<?php

namespace backend\modules\api\controllers;

use common\models\Avaliacao;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class AvaliacaoController extends ActiveController
{
    public $modelClass = Avaliacao::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [HttpBearerAuth::class, QueryParamAuth::class],
            'except' => ['index', 'view'],
        ];
        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        // criar, alterar e apagar são feitos à mão para garantir que cada cliente só mexe nas suas
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = function () {
            $query = Avaliacao::find()->with('user')->orderBy(['data' => SORT_DESC]);
            $pecaId = Yii::$app->request->get('peca_id');
            if ($pecaId) {
                $query->andWhere(['peca_id' => $pecaId]);
            }
            return new ActiveDataProvider(['query' => $query, 'pagination' => false]);
        };
        return $actions;
    }

    protected function verbs()
    {
        return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
        ];
    }

    public function actionCreate()
    {
        $avaliacao = new Avaliacao();
        $avaliacao->load(Yii::$app->request->post(), '');
        $avaliacao->user_id = Yii::$app->user->id;
        $avaliacao->data = date('Y-m-d H:i:s');

        if ($avaliacao->save()) {
            Yii::$app->response->statusCode = 201;
        }
        return $avaliacao;
    }

    public function actionUpdate($id)
    {
        $avaliacao = $this->encontrarDoCliente($id);
        $avaliacao->estrelas = Yii::$app->request->post('estrelas', $avaliacao->estrelas);
        $avaliacao->comentario = Yii::$app->request->post('comentario', $avaliacao->comentario);
        $avaliacao->data = date('Y-m-d H:i:s');
        $avaliacao->save();
        return $avaliacao;
    }

    public function actionDelete($id)
    {
        $this->encontrarDoCliente($id)->delete();
        Yii::$app->response->statusCode = 204;
    }

    private function encontrarDoCliente($id)
    {
        $avaliacao = Avaliacao::findOne($id);
        if ($avaliacao === null) {
            throw new NotFoundHttpException('Avaliação não encontrada.');
        }
        if ($avaliacao->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('Só podes alterar as tuas avaliações.');
        }
        return $avaliacao;
    }
}
