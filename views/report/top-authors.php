<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'ТОП-10 авторов за ' . $year . ' год';
?>

<div class="report-top-authors">
    <h3>Выберите год:</h3>
    <form method="get" action="<?= Url::to(['report/top-authors']) ?>">
        <div class="form-group">
            <input type="number" name="year" value="<?= $year ?>" min="1900" max="2100" style="width: 150px; padding: 5px;">
            <button type="submit" class="btn btn-primary">Показать</button>
        </div>
    </form>

    <h3>Результаты:</h3>
    <?php if (count($topAuthors) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Место</th>
                    <th>Автор</th>
                    <th>Количество книг</th>
                </tr>
            </thead>
            <tbody>
                <?php $place = 1; ?>
                <?php foreach ($topAuthors as $author): ?>
                    <tr>
                        <td><?= $place++ ?></td>
                        <td><?= Html::a(Html::encode($author['full_name']), ['author/view', 'id' => $author['id']]) ?></td>
                        <td><?= $author['books_count'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>За <?= $year ?> год нет данных о книгах.</p>
    <?php endif; ?>
</div>
