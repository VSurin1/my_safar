<?php

namespace managers\frontend\controllers;

use managers\frontend\models\PartnerPaymentSettings;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use common\models\UserMeta;
use yii\helpers\ArrayHelper;
use common\models\DynamicFormModel;
use yii\base\Model;

/**
 * Настройки
 */
class SettingsController extends Controller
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

    public function actionPartnerPayment()
    {
        $this->view->title = 'Настройки';

        $model = $this->findPartnerPaymentSettingsModel();
        $partnerWidgetPaymentSettings = $this->findPartnerWidgetPaymentSettings();
        $modelsUserMeta = UserMeta::findAll(['meta_key' => UserMeta::TYPE_TERMS_OF_CORP]);
        $modelsUserMeta = !empty($modelsUserMeta) ? $modelsUserMeta : [new UserMeta()];

        $modelLoaded = $model->load(Yii::$app->request->post(), 'PartnerPaymentSettings');
        $partnerWidgetSettingsLoaded = $partnerWidgetPaymentSettings->load(Yii::$app->request->post(), 'PartnerWidgetPaymentSettings');

        if ($modelLoaded) {
            $modelsUserMetaOldIDs = ArrayHelper::map($modelsUserMeta, 'id', 'id');
            $modelsUserMeta = DynamicFormModel::createMultiple(UserMeta::classname(), $modelsUserMeta);
            Model::loadMultiple($modelsUserMeta, Yii::$app->request->post());
            $modelsUserMetaDeletedIDs = array_diff($modelsUserMetaOldIDs, array_filter(ArrayHelper::map($modelsUserMeta, 'id', 'id')));

            $valid = $model->validate();
            $valid = DynamicFormModel::validateMultiple($modelsUserMeta) && $valid;

            if ($valid) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    $flag = $model->save(false);

                    if (
                        $partnerWidgetSettingsLoaded &&
                        ( Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isTopManager() )
                    ) {
                        $flag = $flag && $partnerWidgetPaymentSettings->save(false);
                    }

                    if ($flag) {
                        if (!empty($modelsUserMetaDeletedIDs)) {
                            UserMeta::deleteAll(['id' => $modelsUserMetaDeletedIDs]);
                        }
                    }

                    /* @var $modelUserMeta UserMeta */
                    foreach ($modelsUserMeta as $modelUserMeta) {
                        $modelUserMeta->meta_key = $modelUserMeta::TYPE_TERMS_OF_CORP;
                        if (!($flag = $modelUserMeta->save(false))) {
                            $transaction->rollBack();
                            break;
                        }
                    }

                    if ($flag) {
                        $transaction->commit();
                        Yii::$app->session->addFlash('success', 'Успех');
                        return $this->redirect(['partner-payment']);
                    }
                } catch (\Exception $e) {
                    $transaction->rollBack();
                }
            }
        }

        return $this->render('partner-payment', [
            'model' => $model,
            'partnerWidgetPaymentSettings' => $partnerWidgetPaymentSettings,
            'modelsUserMeta' => $modelsUserMeta,
        ]);
    }

    /**
     * Finds the PartnerPaymentSettings model based on slug SLUG_PAYMENT_PARTNER
     * If the model is not found, make a new model
     * @return PartnerPaymentSettings the loaded model
     */
    protected function findPartnerPaymentSettingsModel()
    {
        if (($model = PartnerPaymentSettings::findOne(['slug' => PartnerPaymentSettings::SLUG_PAYMENT_PARTNER])) !== null) {
            return $model;
        }

        return new PartnerPaymentSettings(['slug' => PartnerPaymentSettings::SLUG_PAYMENT_PARTNER]);
    }

    /**
     * Finds the PartnerPaymentSettings model based on slug SLUG_PAYMENT_WIDGET
     *  If the model is not found, make a new model
     * @return PartnerPaymentSettings the loaded model
     */
    protected function findPartnerWidgetPaymentSettings()
    {
        if (($model = PartnerPaymentSettings::findOne(['slug' => PartnerPaymentSettings::SLUG_PAYMENT_WIDGET])) !== null) {
            return $model;
        }

        return new PartnerPaymentSettings(['slug' => PartnerPaymentSettings::SLUG_PAYMENT_WIDGET]);
    }
}