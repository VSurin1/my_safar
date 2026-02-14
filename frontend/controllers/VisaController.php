<?php

namespace frontend\controllers;

use common\models\service\AdditionalService;
use common\models\voucher\VoucherLogo;
use Yii;
use Exception;
use yii\web\Controller;
use yii\helpers\Json;
use frontend\models\form\visa\VisaOrderForm;
use common\models\visa\VisaOrderPerson;
use frontend\models\UserDetail;
use frontend\models\User;
use frontend\models\form\SignupUserForm;
use frontend\components\behaviors\BootstrapBehavior;

/**
 * @property string|null $verification_token
 * @property string|null $token
 */
class VisaController extends Controller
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

    /**
     * @return mixed
     * @throws Exception
     */
    public function actionIndex()
    {
        $this->clearAssets();
        $this->layout = 'template_first/main';

        $model = new VisaOrderForm();

        return $this->render('index', [
            'model' => $model,
        ]);
    }

    public function actionOrder()
    {
        $this->clearAssets();
        $this->layout = 'template_first/main';

        $model = new VisaOrderForm();
        $model->load(Yii::$app->request->get());
        $modelUserDetail = new UserDetail();
        $modelUser = new User();

        $modelVisaOrderPerson = [];
        for($i = 0; $i < $model->people_count; $i++) {
            $modelVisaOrderPerson[] = new VisaOrderPerson();
        }

        $model->load(Yii::$app->request->get());
        $model->user_id = Yii::$app->user->identity->id ?? null;
        $model->price = $model->visaView->price ?? 0;

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (VisaOrderForm::loadMultiple($modelVisaOrderPerson, Yii::$app->request->post())) {
            $model->price = $model->visaView->price ?? 0;

            if (Yii::$app->user->isGuest) {
                $email = Yii::$app->request->post('User')['email'] ?? null;

                if ($email && $user = User::findByEmail($email)) {
                    Yii::$app->user->login($user);
                    $model->user_id = Yii::$app->user->identity->id ?? null;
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
                    $model->user_id = $modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                        ->setEmailAttribute($model)
                        ->setHtmlTemplate('emailVisaOrderGuest-html')
                        ->signup(false, false);
                }
            } else {
                $user = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_visa' => '1'])
                    ->all();

                foreach ($user as $item) {
                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailManagerVIsaOrder-html'],
                                ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo($item->email)
                            ->setSubject('Новый заказ визы')
                            ->send();
                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }
            }

            $model->status = $model::STATUS_WAIT_MODERATOR;
            $model->confirm();
            if ($model->save()) {
                foreach ($modelVisaOrderPerson as $key => &$modelVisaOrderPerson) {
                    $modelVisaOrderPerson->visa_order_id = $model->id;
                    $modelVisaOrderPerson->uploadPassport($key);
                    $modelVisaOrderPerson->uploadScanPhoto($key);
                    $modelVisaOrderPerson->uploadTourProgram($key);
                    $modelVisaOrderPerson->save();
                }

                $modelAdditionalService = new AdditionalService();
                $modelAdditionalService->createOrder($model->id, 'visa');

                if (Yii::$app->user->isGuest) {
                    $user = User::findOne($model->user_id);
                    $model->user_id = $modelSignupUserForm->sendEmail($user);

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
                                ['html' => 'emailVisaOrderPay-html'],
                                [
                                    'user' => Yii::$app->user->identity,
                                    'modelVisaOrderForm' => $model,
                                    'logo' => $modelVoucherLogo
                                ]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo(Yii::$app->user->identity->email)
                            ->setSubject('Заказ на визу')
                            ->send();
                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }

                return $this->redirect(['/user/visa/']);
            }
        }

        return $this->render('order', [
            'modelVisaOrderPerson' => $modelVisaOrderPerson,
            'modelUserDetail' => $modelUserDetail,
            'modelUser' => $modelUser,
            'model' => $model,
            'modelAdditional' => AdditionalService::find()->allVisa(),
        ]);
    }

    public function actionGetViewsVisa()
    {
        $countryId = Yii::$app->request->get('id', false);
        $visaViews = VisaOrderForm::getVisaViewForDropdown($countryId);
        return Json::encode($visaViews);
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
}