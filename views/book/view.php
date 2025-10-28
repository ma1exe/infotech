<?php

use yii\helpers\Html;

$this->title = $model->title;
?>

<div class="book-view">
    <p>
        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'user'): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
        <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-warning']) ?>
    </p>

    <table>
        <tr>
            <th>ID</th>
            <td><?= Html::encode($model->id) ?></td>
        </tr>
        <tr>
            <th>Название</th>
            <td><?= Html::encode($model->title) ?></td>
        </tr>
        <tr>
            <th>Год выпуска</th>
            <td><?= Html::encode($model->year) ?></td>
        </tr>
        <tr>
            <th>ISBN</th>
            <td><?= Html::encode($model->isbn) ?></td>
        </tr>
        <tr>
            <th>Описание</th>
            <td><?= Html::encode($model->description) ?></td>
        </tr>
        <tr>
            <th>Авторы</th>
            <td>
                <?php foreach ($model->authors as $author): ?>
                    <?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?><br>
                <?php endforeach; ?>
            </td>
        </tr>
        <tr>
            <th>Обложка</th>
            <td>
                <?php if ($model->cover_photo): ?>
                    <img src="<?= Yii::getAlias('@web/uploads/covers/' . $model->cover_photo) ?>" alt="Cover" style="max-width: 300px;">
                <?php else: ?>
                    Нет изображения
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>
