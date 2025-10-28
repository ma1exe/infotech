<?php

use yii\helpers\Html;
use yii\grid\GridView;

$this->title = 'Книги';
?>

<div class="book-index">
    <p>
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user'): ?>
            <?= Html::a('Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
        <?php endif; ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'id',
            'title',
            'year',
            [
                'label' => 'Авторы',
                'value' => function($model) {
                    return implode(', ', array_map(function($author) {
                        return $author->full_name;
                    }, $model->authors));
                }
            ],
            'isbn',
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
