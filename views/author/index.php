<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Авторы';
?>

<div class="author-index">
    <p>
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user'): ?>
            <?= Html::a('Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'full_name',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user',
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}',
                'visible' => Yii::$app->user->isGuest || Yii::$app->user->identity->role !== 'user',
            ],
        ],
    ]); ?>
</div>
