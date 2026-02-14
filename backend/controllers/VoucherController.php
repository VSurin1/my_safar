<?php

namespace backend\controllers;

use common\models\voucher\VoucherInfo;
use common\models\voucher\VoucherContacts;
use common\models\voucher\VoucherLogo;
use common\components\SubscriptionCheckBehavior;
use yii\web\Controller;
use Yii;

class VoucherController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }
    public function actionIndex()
    {
        // Load models
        $voucherInfo = VoucherInfo::findOne(1);
        $voucherContacts = VoucherContacts::findOne(1);
        $voucherLogo = VoucherLogo::findOne(1);

        if (!$voucherInfo) {
            $voucherInfo = new VoucherInfo();
        }

        if (!$voucherContacts) {
            $voucherContacts = new VoucherContacts();
        }

        if (!$voucherLogo) {
            $voucherLogo = new VoucherLogo();
        }

        if (Yii::$app->request->post('VoucherInfo')) {
            $voucherInfo->load(Yii::$app->request->post());
            if ($voucherInfo->save()) {
                Yii::$app->session->setFlash('success', 'Информация сохранена.');
                return $this->refresh();
            }
        }

        if (Yii::$app->request->post('VoucherContacts')) {
            $voucherContacts->load(Yii::$app->request->post());
            if ($voucherContacts->save()) {
                Yii::$app->session->setFlash('success', 'Контактные данные сохранены.');
                return $this->refresh();
            }
        }

        if (Yii::$app->request->post('VoucherLogo')) {
            $voucherLogo->load(Yii::$app->request->post());
            if ($voucherLogo->upload()->save()) {
                Yii::$app->session->setFlash('success', 'Логотип сохранен.');
                return $this->refresh();
            }
        }

        return $this->render('index', [
            'voucherInfo' => $voucherInfo,
            'voucherContacts' => $voucherContacts,
            'voucherLogo' => $voucherLogo,
        ]);
    }
}