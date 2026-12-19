
<?php

/* @var $this \yii\web\View */
/* @var $content string */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);
?>

<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'VeloRent — аренда электровелосипедов') ?></title>
    <?php $this->head() ?>
</head>

<body>
<?php $this->beginBody() ?>

<header>
    <?php
    NavBar::begin([
        'brandLabel' => 'VeloRent',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-lg navbar-dark bg-dark fixed-top',
        ],
    ]);

   
$items = [
    ['label' => 'Главная', 'url' => ['/site/index']],
    ['label' => 'О нас', 'url' => ['/site/about']],
    ['label' => 'Велосипеды', 'url' => ['/site/bikes']],
    ['label' => 'Контакты', 'url' => ['/site/contact']],
];

// Ссылка на админ-панель только для администратора
if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) {
    $items[] = [
        'label' => 'Админ-панель',
        'url' => ['/admin/index'],
    ];
}

// Регистрация и вход для гостей
if (Yii::$app->user->isGuest) {
    $items[] = ['label' => 'Регистрация', 'url' => ['/user/create']];
    $items[] = ['label' => 'Вход', 'url' => ['/site/login']];
} else {
    $items[] = [
        'label' => 'Выход (' . Html::encode(Yii::$app->user->identity->email) . ')',
        'url' => ['/site/logout'],
        'linkOptions' => ['data-method' => 'post'],
    ];
}

echo Nav::widget([
    'options' => ['class' => 'navbar-nav ml-auto'],
    'items' => $items,
]);


    NavBar::end();
    ?>
</header>

<main>
<?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
    <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
        <?= Html::encode($message) ?>
    </div>
<?php endforeach; ?>
    
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div>
                <h3>VeloRent</h3>
                <p>Открой природу на двух колёсах.</p>
            </div>

            <div>
                <p>Аренда электровелосипедов для прогулок и путешествий.</p>
                <p>&copy; VeloRent <?= date('Y') ?>. Все права защищены.</p>
            </div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
