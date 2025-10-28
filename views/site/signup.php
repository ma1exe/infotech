<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>

<div class="site-signup">
    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group">
        <?= $form->field($model, 'username')->textInput(['autofocus' => true])->label('Имя пользователя') ?>
    </div>

    <div class="form-group">
        <?= $form->field($model, 'email')->textInput()->label('Email') ?>
    </div>

    <div class="form-group">
        <?= $form->field($model, 'password')->passwordInput()->label('Пароль') ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <p>Уже есть аккаунт? <?= Html::a('Войдите', ['login']) ?></p>
</div>
