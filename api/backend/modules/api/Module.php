<?php

namespace backend\modules\api;

use Yii;
use yii\web\Response;

/**
 * API REST usada pela app Android.
 * Não usa sessão: o cliente identifica-se com o token que recebe no login.
 */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'backend\modules\api\controllers';

    public function init()
    {
        parent::init();
        Yii::$app->user->enableSession = false;
        Yii::$app->user->loginUrl = null;
        Yii::$app->response->format = Response::FORMAT_JSON;
    }
}
