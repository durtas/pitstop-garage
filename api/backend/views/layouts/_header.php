<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    ['label' => 'Peças', 'url' => ['/peca/index'], 'visible' => !Yii::$app->user->isGuest],
    ['label' => 'Categorias', 'url' => ['/categoria/index'], 'visible' => !Yii::$app->user->isGuest],
    ['label' => 'Carros', 'url' => ['/carro/index'], 'visible' => !Yii::$app->user->isGuest],
    ['label' => 'Encomendas', 'url' => ['/encomenda/index'], 'visible' => !Yii::$app->user->isGuest],
    ['label' => 'Avaliações', 'url' => ['/avaliacao/index'], 'visible' => !Yii::$app->user->isGuest],
    ['label' => 'Clientes', 'url' => ['/cliente/index'], 'visible' => !Yii::$app->user->isGuest],
    [
        'label' => 'Entrar',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => 'Sair (' . Html::encode(Yii::$app->user->identity?->username) . ')',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];
?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav me-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?= Html::button(
        '&#127769;',
        [
            'id' => 'theme-toggle',
            'class' => 'btn btn-link nav-link fs-5',
            'aria-label' => 'Mudar para o modo escuro',
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
