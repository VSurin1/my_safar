<?php

namespace frontend\controllers;

use backend\models\search\FaqSearch;
use common\models\InstallmentOrder;
use common\models\InstallmentEmails;
use common\models\PageInstallmentContent;
use common\models\ExchangeRate;
use common\models\SeoPages;
use common\models\voucher\VoucherLogo;
use Yii;
use yii\base\BaseObject;
use yii\web\Controller;
use yii\helpers\Json;
use yii\web\UploadedFile;
use yii\helpers\Base64;
use yii\helpers\FileHelper;

class InstallmentController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new FaqSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $modelPageContent = PageInstallmentContent::find()->all();
        $modelSeoContentWithInstallmentPage = SeoPages::findOne(['page' => 'installment']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'modelPageContent' => $modelPageContent,
            'modelSeoContentWithInstallmentPage' => $modelSeoContentWithInstallmentPage,
        ]);

    }

    public function actionOrder() {
        $tourName = Yii::$app->request->get('tourName');
        $tourPrice = Yii::$app->request->get('tourPrice');

        $modelCurrency = ExchangeRate::find()->all();

        return $this->render('order/index', [
            'tourName' => $tourName,
            'tourPrice' => $tourPrice,
            'modelCurrency' => $modelCurrency
        ]);
    }

    public function actionSaveOrder() {

        $model = new InstallmentOrder();

        $model->full_name = Yii::$app->request->post('full_name') ?? '';
        $model->first_name = Yii::$app->request->post('first_name') ?? '';
        $model->last_name = Yii::$app->request->post('last_name') ?? '';
        $model->phone = Yii::$app->request->post('phone');
        $model->email = Yii::$app->request->post('email');
        $model->name_tour = Yii::$app->request->post('name_tour');
        $model->sum_installment = Yii::$app->request->post('sum_installment');
        $model->price_tour = Yii::$app->request->post('price_tour');
        $model->months_installment = Yii::$app->request->post('months_installment');

        $passportPhoto = UploadedFile::getInstanceByName('passportPhoto');

        if ($passportPhoto) {
            $baseName = md5(uniqid($passportPhoto->baseName, true));
            $extension = $passportPhoto->extension;
            $uniqueName = $baseName . '.' . $extension;
        }

        $model->passport_photo = $uniqueName;

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($model->save() && $model->upload()) {

            $modelEmails = InstallmentEmails::find()->select('email')->column();

            try {
                $resultSentMessage = Yii::$app
                    ->mailer
                    ->compose(
                        ['html' => 'installmentOrder-html'],
                        ['model' => $model, 'logo' => $modelVoucherLogo]
                    )
                    ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                    ->setTo($modelEmails)
                    ->setSubject('Новый заказ на рассрочку')
                    ->send();

                if (!$resultSentMessage) {
                    Yii::error('Failed to send email');
                }
            } catch (\Exception $e) {
                Yii::error('Error sending email');
            }
            
            return $this->render('order/success');
        };
    }
}