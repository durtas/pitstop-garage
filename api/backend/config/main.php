<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'language' => 'pt-PT',
    'name' => 'PitStop Garage',
    'modules' => [
        'api' => [
            'class' => \backend\modules\api\Module::class,
        ],
    ],
    // o backoffice é só para administradores; a API e o login ficam de fora
    'as acesso' => [
        'class' => \yii\filters\AccessControl::class,
        'except' => ['site/login', 'site/error', 'api/*', 'debug/*', 'gii/*'],
        'rules' => [
            [
                'allow' => true,
                'roles' => ['@'],
                'matchCallback' => function () {
                    return Yii::$app->user->identity->admin == 1;
                },
            ],
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
            'parsers' => [
                'application/json' => \yii\web\JsonParser::class,
            ],
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // API para a app Android
                'GET api/ping' => 'api/auth/ping',
                'POST api/login' => 'api/auth/login',
                'POST api/registo' => 'api/auth/registo',
                'POST api/logout' => 'api/auth/logout',
                [
                    'class' => \yii\rest\UrlRule::class,
                    'controller' => ['api/categorias' => 'api/categoria', 'api/carros' => 'api/carro', 'api/pecas' => 'api/peca'],
                    'only' => ['index', 'view'],
                ],
                [
                    'class' => \yii\rest\UrlRule::class,
                    'controller' => ['api/avaliacoes' => 'api/avaliacao'],
                ],
                'GET api/carrinho' => 'api/carrinho/index',
                'POST api/carrinho' => 'api/carrinho/create',
                'PUT,PATCH api/carrinho/<id:\d+>' => 'api/carrinho/update',
                'DELETE api/carrinho/<id:\d+>' => 'api/carrinho/delete',
                'DELETE api/carrinho' => 'api/carrinho/esvaziar',
                'GET api/encomendas' => 'api/encomenda/index',
                'GET api/encomendas/<id:\d+>' => 'api/encomenda/view',
                'POST api/encomendas' => 'api/encomenda/create',
                'POST api/encomendas/<id:\d+>/cancelar' => 'api/encomenda/cancelar',
            ],
        ],
    ],
    'params' => $params,
];
