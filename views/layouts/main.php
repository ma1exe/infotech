<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; background: white; }
        nav { background: #333; padding: 10px 0; }
        nav ul { list-style: none; margin: 0; padding: 0; display: flex; justify-content: center; }
        nav li { margin: 0 15px; }
        nav a { color: white; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table th, table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background: #f8f9fa; }
        .btn { display: inline-block; padding: 8px 16px; margin: 5px; text-decoration: none; border-radius: 3px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: black; }
        .form-group { margin: 15px 0; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px; }
        .form-group select[multiple] { height: 150px; }
    </style>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<nav>
    <ul>
        <li><?= Html::a('Главная', ['site/index']) ?></li>
        <li><?= Html::a('Книги', ['book/index']) ?></li>
        <li><?= Html::a('Авторы', ['author/index']) ?></li>
        <li><?= Html::a('Отчет ТОП-10', ['report/top-authors']) ?></li>
        <li><?= Html::a('Подписка', ['subscription/subscribe']) ?></li>
        <?php if (Yii::$app->user->isGuest): ?>
            <li><?= Html::a('Вход', ['site/login']) ?></li>
            <li><?= Html::a('Регистрация', ['site/signup']) ?></li>
        <?php else: ?>
            <li>Привет, <?= Html::encode(Yii::$app->user->identity->username) ?></li>
            <li><?= Html::a('Выход', ['site/logout'], ['data-method' => 'post']) ?></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="container">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php foreach (Yii::$app->session->getAllFlashes() as $key => $message): ?>
        <div class="alert alert-<?= $key ?>">
            <?= $message ?>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
