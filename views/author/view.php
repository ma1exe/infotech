<?php

use yii\helpers\Html;

$this->title = $model->full_name;
?>

<div class="author-view">
    <p>
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user'): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Подписаться на автора', ['subscription/subscribe', 'author_id' => $model->id], ['class' => 'btn btn-success']) ?>
        <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-warning']) ?>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <td><?= Html::encode($model->id) ?></td>
        </tr>
        <tr>
            <th>ФИО</th>
            <td><?= Html::encode($model->full_name) ?></td>
        </tr>
    </table>

    <h3>Книги автора:</h3>
    <?php if (count($model->books) > 0): ?>
        <ul>
            <?php foreach ($model->books as $book): ?>
                <li>
                    <?= Html::a(Html::encode($book->title), ['book/view', 'id' => $book->id]) ?>
                    (<?= $book->year ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>У этого автора пока нет книг в каталоге.</p>
    <?php endif; ?>
</div>
