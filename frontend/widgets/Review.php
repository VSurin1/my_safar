<?php

namespace frontend\widgets;

use Yii;
use yii\base\Widget;
use common\models\Reviews;
use common\models\UserTransaction;

class Review extends Widget
{
    public function run()
    {
        if ((new Reviews)->load(Yii::$app->request->post())) {
            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Отзыв добавлен']);
        }

        if (Yii::$app->user->isGuest) {
            return $this->render('review/guest');
        }

        $model = Reviews::findOne(['user_id' => Yii::$app->user->identity->id]);
        if ($model) {
            return $this->render('review/message');
        }

        $model = new Reviews();
        $model->user_id = Yii::$app->user->identity->id;
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            $modelUserTransaction = new UserTransaction([
                'type' => UserTransaction::TYPE_REPLENISHED,
                'date' => time(),
                'user_id' => Yii::$app->user->identity->id,
                'amount' => $model->amountBonus
            ]);
            $modelUserTransaction->save();
            Yii::$app->response->refresh();
        }

        return $this->render('review/form', ['model' => $model]);
    }
}