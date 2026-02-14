<?php

namespace frontend\controllers;

use frontend\models\form\CountryForm;
use Yii;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;

/**
 * PlaneFlight controller
 */
class GeoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'change' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionChange()
    {
        $model = new CountryForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->setCountry();
        } else {
            throw new BadRequestHttpException('Ошибка, запрос неверный.');
        }
        return $this->redirect($model->returnURL);
    }
}
