<?php

namespace backend\modules\api\controllers;

use backend\modules\api\models\RegistoForm;
use common\models\User;
use Yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use yii\rest\Controller;
use yii\web\UnauthorizedHttpException;

class AuthController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = [
            'class' => CompositeAuth::class,
            'authMethods' => [HttpBearerAuth::class, QueryParamAuth::class],
            'only' => ['logout'],
        ];
        return $behaviors;
    }

    protected function verbs()
    {
        return [
            'ping' => ['GET'],
            'login' => ['POST'],
            'registo' => ['POST'],
            'logout' => ['POST'],
        ];
    }

    // usado no ecrã Configurações para testar o endereço do servidor
    public function actionPing()
    {
        return ['ok' => true, 'servidor' => 'PitStop Garage'];
    }

    public function actionLogin()
    {
        $email = Yii::$app->request->post('email', '');
        $password = Yii::$app->request->post('password', '');

        $user = User::findByEmail((string)$email);
        if ($user === null || !$user->validatePassword((string)$password)) {
            throw new UnauthorizedHttpException('Email ou password errados.');
        }

        $user->generateAccessToken();
        $user->save(false);

        return ['token' => $user->access_token, 'utilizador' => $user];
    }

    public function actionRegisto()
    {
        $form = new RegistoForm();
        $form->load(Yii::$app->request->post(), '');

        $user = $form->registar();
        if ($user === null) {
            return $form; // devolve 422 com a lista de erros
        }

        Yii::$app->response->statusCode = 201;
        return ['token' => $user->access_token, 'utilizador' => $user];
    }

    public function actionLogout()
    {
        $user = Yii::$app->user->identity;
        $user->access_token = null;
        $user->save(false);
        Yii::$app->response->statusCode = 204;
    }
}
