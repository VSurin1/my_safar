<?php

namespace partners\frontend\controllers;

use common\models\UserMeta;
use managers\frontend\models\PartnerPaymentSettings;
use yii\filters\AccessControl;
use yii\web\Controller;

/**
 * Настройки
 */
class TermsController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->view->title = 'Условия сотрудничества';

        $model = PartnerPaymentSettings::findOne(['slug' => PartnerPaymentSettings::SLUG_PAYMENT_PARTNER]);
        $modelUserMeta = UserMeta::findAll(['meta_key' => UserMeta::TYPE_TERMS_OF_CORP]);

        return $this->render('index', [
            'model' => $model,
            'modelUserMeta' => $modelUserMeta,
        ]);
    }
}