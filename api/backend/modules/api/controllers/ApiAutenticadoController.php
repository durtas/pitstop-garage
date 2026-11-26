<?php

namespace backend\modules\api\controllers;

use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use yii\rest\Controller;

/**
 * Base dos controladores que precisam de login.
 * O token vai no cabeçalho "Authorization: Bearer <token>" ou no endereço, com ?access-token=<token>
 */
class ApiAutenticadoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [HttpBearerAuth::class, QueryParamAuth::class],
        ];
        return $behaviors;
    }
}
