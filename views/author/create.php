<?php

$this->title = 'Добавить автора';
?>

<div class="author-create">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
