<?php

$this->title = 'Редактировать автора: ' . $model->full_name;
?>

<div class="author-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
