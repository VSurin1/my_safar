<?php

namespace frontend\controllers;

use common\models\service\AdditionalService;
use common\models\voucher\VoucherLogo;
use Yii;
use yii\web\Controller;
use yii\helpers\Json;
use frontend\models\form\transfer\TransferForm;
use common\models\transfer\TransferOrder;
use frontend\models\UserDetail;
use frontend\models\User;
use frontend\models\form\SignupUserForm;
use frontend\components\behaviors\BootstrapBehavior;

/**
 * @property string|null $verification_token
 * @property string|null $token
 */
class TransferController extends Controller
{
    private $verification_token;
    private $token;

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
        $this->clearAssets();
        $this->layout = 'template_first/main';

        $model = new TransferForm();

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionOrder()
    {
        $this->clearAssets();
        $this->layout = 'template_first/main';

        $model = new TransferForm();
        $modelTransferOrder = new TransferOrder();
        $modelUserDetail = new UserDetail();
        $modelUser = new User();
        $modelTransferOrder->load(Yii::$app->request->get(), 'TransferForm');
        $modelTransferOrder->user_id = Yii::$app->user->identity->id ?? null;
        $modelTransferOrder->transfer_airport_id = 9999;
        $modelTransferOrder->from_city = Yii::$app->request->get('TransferForm')['from_city'];
        $modelTransferOrder->to_city = 9999;
        $modelTransferOrder->transfer_id = Yii::$app->request->get('TransferForm')['transfer'];
        $modelTransferOrder->transfer_route_id = Yii::$app->request->get('TransferForm')['route'];
        $modelTransferOrder->phone = Yii::$app->user->identity->userDetail->phone ?? null;
        $modelVoucherLogo = VoucherLogo::findOne(1);

        $model->load(Yii::$app->request->get());
        if ($modelTransferOrder->load(Yii::$app->request->post())) {
            if (Yii::$app->user->isGuest) {
                $email = Yii::$app->request->post('User')['email'] ?? null;

                if ($email && $user = User::findByEmail($email)) {
                    Yii::$app->user->login($user);
                    $modelTransferOrder->user_id = Yii::$app->user->identity->id ?? null;
                } else {
                    $this->generateEmailVerificationToken();
                    $this->generateViewToken();
                    $modelUserDetail->load(Yii::$app->request->post());

                    $modelSignupUserForm = new SignupUserForm();
                    $password = $modelSignupUserForm->randomPassword();
                    $modelSignupUserForm->email = Yii::$app->request->post('User')['email'];
                    $modelSignupUserForm->password = $password;
                    $modelSignupUserForm->password_repeat = $password;
                    $modelSignupUserForm->full_name = $modelUserDetail->full_name;
                    $modelSignupUserForm->phone = $modelUserDetail->phone;
                    $modelTransferOrder->user_id = $modelSignupUserForm->signup(false, false);
                    $modelTransferOrder->phone = $modelUserDetail->phone;
                }
            } else {
                $user = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_transfer' => '1'])
                    ->all();

                foreach ($user as $item) {
                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailManagerTransferOrder-html'],
                                ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo($item->email)
                            ->setSubject('Новый заказ трансфера')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }

            }

            $modelTransferOrder->ticket = '-';

//            if ($modelTransferOrder->return_flight == 0) {
//                $modelTransferOrder->date_of_departure = null;
//                $modelTransferOrder->time_of_departure = '00:00:00';
//                $modelTransferOrder->flight_number_of_departure = 'TEST';
//                $modelTransferOrder->terminal_number_of_departure = 'TEST';
//            }

            if ($modelTransferOrder->save()) {
                $modelAdditionalService = new AdditionalService();
                $modelAdditionalService->createOrder($modelTransferOrder->id, 'transfer');

                if (Yii::$app->user->isGuest) {
                    $modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                        ->setEmailAttribute(['modelTransferOrder' => $modelTransferOrder, 'password' => $password])
                        ->setHtmlTemplate('emailTransferOrderGuest-html')
                        ->sendEmail($modelTransferOrder->user);

                    Yii::$app->session->addFlash('success', [
                        'title' => Yii::t('app', 'Ваш заказ почти оформлен'),
                        'body' => Yii::t('app', 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.')
                    ]);
                    return $this->goHome();
                } else {
                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailVerifyAfterUserOrderTransfer-html'],
                                ['user' => Yii::$app->user->identity, 'modelTransferOrder' => $modelTransferOrder, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo(Yii::$app->user->identity->email)
                            ->setSubject('Заказ на трансфер')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }

                return $this->redirect(['/user/transfer/']);
            }
        }

        return $this->render('order', [
            'modelTransferOrder' => $modelTransferOrder,
            'model' => $model,
            'modelUserDetail' => $modelUserDetail,
            'modelUser' => $modelUser,
            'modelAdditional' => AdditionalService::find()->allTransfer(),
        ]);
    }

    /**
     * Generates new token for email verification
     */
    public function generateEmailVerificationToken()
    {
        $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Generates new token for guest view
     */
    public function generateViewToken()
    {
        $this->token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function actionGetCities()
    {
        $countryId = Yii::$app->request->get('id', false);
        $cities = TransferForm::getCitiesForDropdown($countryId);
        return Json::encode($cities);
    }

    public function actionGetAirports()
    {
        $cityId = Yii::$app->request->get('id', false);
        $airports = TransferForm::getAirportsForDropdown($cityId);
        return Json::encode($airports);
    }
}