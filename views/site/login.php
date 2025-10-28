<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход';
?>

<div class="site-login">
    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group">
        <?= $form->field($model, 'username')->textInput(['autofocus' => true])->label('Имя пользователя') ?>
    </div>

    <div class="form-group">
        <?= $form->field($model, 'password')->passwordInput()->label('Пароль') ?>
    </div>

    <div class="form-group">
        <?= $form->field($model, 'rememberMe')->checkbox()->label('Запомнить меня') ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Войти', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    <p>Нет аккаунта? <?= Html::a('Зарегистрируйтесь', ['signup']) ?></p>
</div>
