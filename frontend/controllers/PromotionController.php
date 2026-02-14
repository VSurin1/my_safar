<?php


namespace frontend\controllers;


use common\models\DiscountPage;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PromotionController extends Controller
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => DiscountPage::find()->orderBy(['id' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 6,
            ]
        ]);

        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionView($id)
    {
        $model = DiscountPage::find()->where(['id' => $id, 'enable' => true])->one();
        if (!$model) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        $prev = DiscountPage::find()->where(['<', 'id', $id])->andWhere(['enable' => true])->orderBy(['id' => SORT_DESC])->one();
        $next = DiscountPage::find()->where(['>', 'id', $id])->andWhere(['enable' => true])->orderBy(['id' => SORT_ASC])->one();

        return $this->render('view', compact('model', 'prev', 'next'));
    }
}