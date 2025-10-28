<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true])->label('Название') ?>

    <?= $form->field($model, 'year')->textInput(['type' => 'number'])->label('Год выпуска') ?>

    <?= $form->field($model, 'description')->textarea(['rows' => 6])->label('Описание') ?>

    <?= $form->field($model, 'isbn')->textInput(['maxlength' => true])->label('ISBN') ?>

    <?= $form->field($model, 'author_ids')->listBox(
        ArrayHelper::map($authors, 'id', 'full_name'),
        ['multiple' => true, 'size' => 10]
    )->label('Авторы (удерживайте Ctrl для выбора нескольких)') ?>

    <?= $form->field($model, 'coverFile')->fileInput()->label('Загрузить обложку') ?>

    <?php if ($model->cover_photo): ?>
        <div class="form-group">
            <label>Текущая обложка:</label><br>
            <img src="<?= Yii::getAlias('@web/uploads/covers/' . $model->cover_photo) ?>" style="max-width: 200px;">
        </div>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-warning']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
