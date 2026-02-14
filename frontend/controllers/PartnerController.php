<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use frontend\components\behaviors\BootstrapBehavior;
use frontend\models\form\partner\SignupForm;
use yii\widgets\ActiveForm;


/**
 * Partner controller
 *
 * @method BootstrapBehavior clearAssets
 */
class PartnerController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            BootstrapBehavior::class,
        ];
    }
    public function actionIndex()
    {
        $this->layout = 'partner/main';
        $this->clearAssets();

        $model = new SignupForm();

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionRegisterValidationAjax()
    {
        $model = new SignupForm();
        $request = \Yii::$app->getRequest();
        if ($request->isPost && $model->load($request->post())) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }
    }

    public function actionRegisterAjax()
    {
        $model = new SignupForm();
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        if (
            Yii::$app->request->isAjax
            && $model->load(Yii::$app->request->post())
            && $model->signup()
        ) {
            Yii::$app->session->addFlash('success', [
                'title' => 'Заявка на партнерстово',
                'body' => 'Ваш заявка отправлена успешно'
            ]);

            return [
                'data' => [
                    'success' => true,
                    'model' => $model,
                    'message' => 'Model has been saved.',
                ],
                'code' => 0,
            ];
        }

        Yii::$app->session->addFlash('error', [
            'title' => 'Заявка на партнерстово',
            'body' => (function() use($model) {
                $res = '<ul>';
                foreach ($model->getErrors() as $attributeErrors) {
                    foreach ($attributeErrors as $error) {
                        $res .= '<li>' . $error . '</li>';
                    }
                }
                $res .= '</ul>';

                return $res;
            })()
        ]);

        return [
            'data' => [
                'success' => false,
                'model' => null,
                'message' => 'Что-то пошло не так, обратитесь к администратору',
            ],
            'code' => 1,
        ];
    }
}