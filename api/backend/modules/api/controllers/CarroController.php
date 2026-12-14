<?php

namespace backend\modules\api\controllers;

use common\models\Carro;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;

class CarroController extends ActiveController
{
    public $modelClass = Carro::class;

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => Carro::find()->orderBy(['marca' => SORT_ASC, 'modelo' => SORT_ASC]),
                'pagination' => false,
            ]);
        };
        return $actions;
    }
}
