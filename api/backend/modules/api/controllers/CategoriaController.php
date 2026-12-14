<?php

namespace backend\modules\api\controllers;

use common\models\Categoria;
use yii\data\ActiveDataProvider;
use yii\rest\ActiveController;

class CategoriaController extends ActiveController
{
    public $modelClass = Categoria::class;

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => Categoria::find()->orderBy('nome'),
                'pagination' => false,
            ]);
        };
        return $actions;
    }
}
