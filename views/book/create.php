<?php

$this->title = 'Добавить книгу';
?>

<div class="book-create">
    <?= $this->render('_form', [
        'model' => $model,
        'authors' => $authors,
    ]) ?>
</div>
