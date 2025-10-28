<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use app\models\Author;
use yii\web\Controller;

class SubscriptionController extends Controller
{
    /**
     * Подписка на автора (доступна для гостей)
     */
    public function actionSubscribe()
    {
        $model = new Subscription();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Вы успешно подписались на уведомления о новых книгах автора!');
            return $this->redirect(['author/view', 'id' => $model->author_id]);
        }

        return $this->render('subscribe', [
            'model' => $model,
            'authors' => Author::find()->all(),
        ]);
    }
}
