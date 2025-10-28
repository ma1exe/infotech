<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;

$this->title = 'Подписка на уведомления';
?>

<div class="subscription-subscribe">
    <p>Подпишитесь на уведомления о новых книгах вашего любимого автора! Вы будете получать SMS при добавлении новой книги.</p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'placeholder' => '+79991234567'])->label('Номер телефона') ?>

    <?= $form->field($model, 'author_id')->dropDownList(
        ArrayHelper::map($authors, 'id', 'full_name'),
        ['prompt' => 'Выберите автора']
    )->label('Автор') ?>

    <div class="form-group">
        <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
