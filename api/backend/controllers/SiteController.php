<?php

declare(strict_types=1);

namespace backend\controllers;

use common\models\Encomenda;
use common\models\LoginForm;
use common\models\Peca;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        return $this->render('index', [
            'numPecas' => Peca::find()->count(),
            'pecasStockBaixo' => Peca::find()->where(['<', 'stock', 5])->orderBy('stock')->all(),
            'numPendentes' => Encomenda::find()->where(['estado' => 'pendente'])->count(),
            'numClientes' => User::find()->where(['admin' => 0])->count(),
            'ultimasEncomendas' => Encomenda::find()->with('user')->orderBy(['data' => SORT_DESC])->limit(5)->all(),
        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            if (Yii::$app->user->identity->admin == 1) {
                return $this->goBack();
            }
            Yii::$app->user->logout();
            $model->addError('username', 'Esta conta não tem acesso ao backoffice.');
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout(): Response
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
