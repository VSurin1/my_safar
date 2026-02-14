<?php

namespace frontend\controllers;

use common\models\Hotel;
use common\models\hotel\HotelOrder;
use common\models\HotelBasket;
use common\models\HotelRoom;
use common\models\OrderHotel;
use common\models\visa\VisaOrderPerson;
use common\models\voucher\VoucherLogo;
use DateInterval;
use DatePeriod;
use DateTime;
use frontend\models\form\SignupUserForm;
use frontend\models\form\visa\VisaOrderForm;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use common\models\City;
use yii\web\Controller;
use yii\helpers\ArrayHelper;
use yii\data\ArrayDataProvider;
use kartik\depdrop\DepDropAction;
use frontend\models\form\HotelForm;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class HotelController extends Controller
{
    private $verification_token;
    private $token;

    public function actions()
    {
        return ArrayHelper::merge(parent::actions(), [
            'get-cities-for-country' => [
                'class' => DepDropAction::class,
                'allowEmpty' => true,
                'outputCallback' => function () {
                    $parents = Yii::$app->request->post('depdrop_parents');
                    return City::find()->select(['id', 'title as name'])->where(['country_id' => $parents[0]])->asArray()->all();
                }
            ]
        ]);
    }

    public function actionIndex()
    {
        $this->layout = 'new/main';
        $model = new HotelForm();        

        $request = Yii::$app->request;
        $country = $request->get('country');
        $city = $request->get('city');
        $dates = $request->get('dates');
        $adults = $request->get('adults');
        $sort = $request->get('sort');
        $price = $request->get('price');

        if (!empty($country)) {
            $model->city = $country;
        }

        if (!empty($city)) {
            $model->city = $city;
        }

        $model->collectFilters($request->get());

        if ($dates) {
            list($startDate, $endDate) = explode('-', $dates);
            $model->check_in_date = $startDate;
            $model->start_date = $startDate;
            $model->end_date = $endDate;

            // Calculate the date difference
            $numberOfNights = (new DateTime($model->end_date))->diff(new DateTime($model->start_date))->days;
            $model->numberOfNights = $numberOfNights > 1 ? $numberOfNights - 1 : 1;
        }

        $model->place_count = $adults;

        if ($sort) {
            $model->sorting = $sort;
        }

        if ($price) {
            $model->priceFilter = $price;
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $model->find2(),
            'pagination' => [
                'pageSize' => 2,
            ],
        ]);

        return $this->render('index', [
            'model' => $model,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionShow($hotel)
    {
        $this->layout = 'new/main';

        $model = Hotel::find()->where(['slug' => $hotel])->one();
        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->render('show', [
            'model' => $model,
        ]);
    }

    public function actionRoom($room)
    {
        $this->layout = 'new/main';

        $model = HotelRoom::find()->where(['slug' => $room])->one();
        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->render('room', [
            'model' => $model,
        ]);
    }

    public function actionRooms($hotel)
    {
        $this->layout = 'new/main';

        $model = Hotel::find()->where(['slug' => $hotel])->one();
        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->render('rooms', [
            'model' => $model,
        ]);

    }

    public function actionOrder()
    {
        $model = new HotelOrder();
        $modelUserDetail = new UserDetail();

        //todo refactor
        $dateFrom = DateTime::createFromFormat('d.m.Y', Yii::$app->request->get('date_from'))->format('Y-m-d');
        $dateTo = DateTime::createFromFormat('d.m.Y', Yii::$app->request->get('date_to'))->format('Y-m-d');

        $model->room_id = Yii::$app->request->get('room-id');
        $model->date_from = $dateFrom;
        $model->date_to = $dateTo;
        $model->first_name = Yii::$app->request->get('first_name');
        $model->last_name = Yii::$app->request->get('last_name');
        $model->middle_name = Yii::$app->request->get('middle_name');
        $model->phone_booking = Yii::$app->request->get('phone_booking');
        $model->email_booking = Yii::$app->request->get('email_booking');
        $model->room_id = Yii::$app->request->get('room-id');

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($model->validate()) {
            if (Yii::$app->user->isGuest) {
                if (User::findByEmail(Yii::$app->request->get('email_booking'))) {
                    return $this->redirect(['site/login/?alert=login']);
                }

                $this->generateEmailVerificationToken();
                $this->generateViewToken();

                $modelUserDetail->phone = Yii::$app->request->get('phone_booking');
                $modelUserDetail->first_name = Yii::$app->request->get('first_name');
                $modelUserDetail->last_name = Yii::$app->request->get('last_name');
                $modelUserDetail->middle_name = Yii::$app->request->get('middle_name');

                $modelSignupUserForm = new SignupUserForm();
                $password = $modelSignupUserForm->randomPassword();
                $modelSignupUserForm->email = Yii::$app->request->get('email_booking');
                $modelSignupUserForm->password = $password;
                $modelSignupUserForm->password_repeat = $password;
                $modelSignupUserForm->full_name = $modelUserDetail->first_name. ' ' . $modelUserDetail->last_name;
                $modelSignupUserForm->first_name = $modelUserDetail->first_name;
                $modelSignupUserForm->last_name = $modelUserDetail->last_name;
                $modelSignupUserForm->middle_name = $modelUserDetail->middle_name;
                $modelSignupUserForm->phone = $modelUserDetail->phone;
                $model->user_id = (int)$modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                    ->setHtmlTemplate('emailVerifyAfterOrder-html')
                    ->setTextTemplate('emailVerifyAfterOrder-text')
                    ->signup();

            } else {
                $model->user_id = Yii::$app->user->identity->id;

                try {
                    $resultSentMessage = Yii::$app
                        ->mailer
                        ->compose(
                            ['html' => 'emailHotelOrder-html'],
                            ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                        ->setTo(Yii::$app->user->identity->email)
                        ->setSubject('Заказ на отель')
                        ->send();

                    if (!$resultSentMessage) {
                        Yii::error('Failed to send email');
                    }
                } catch (\Exception $e) {
                    Yii::error('Error sending email');
                }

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
                            ->setSubject('Новый заказ на отель')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }
            }
            if ($model->save()) {
                if (Yii::$app->user->isGuest) {
                    Yii::$app->session->addFlash('success', [
                        'title' => 'Ваш заказ почти оформлен',
                        'body' => 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.'
                    ]);
                    return $this->goHome();
                }

                return $this->redirect(['/user/hotels/']);
            }
        }

        var_dump('RENDER'); die;
    }

    public function actionPrepareOrderPrice()
    {
        // Step 1: Convert date strings to DateTime objects
        $dateFromObj = new DateTime(Yii::$app->request->get('date_from'));
        $dateToObj = new DateTime(Yii::$app->request->get('date_to'));

        // Step 2: Calculate the number of days between the two dates
        $interval = new DateInterval('P1D'); // 1 day interval
        $dateRange = new DatePeriod($dateFromObj, $interval, $dateToObj);

        // Step 3: Get the daily price for the room and calculate the sum price
        $sumPrice = 0;
        $room = HotelRoom::findOne(Yii::$app->request->get('room_id'));

        foreach ($dateRange as $date) {
            if ($date < $dateToObj) {
                $dailyPrice = $room->getPriceByDay($date->format('Y-m-d'));
                $sumPrice += $dailyPrice;
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return [
            'sumPrice' => $sumPrice,
        ];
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