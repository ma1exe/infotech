<?php

$this->title = 'Редактировать книгу: ' . $model->title;
?>

<div class="book-update">
    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
    ]) ?>
</div>
