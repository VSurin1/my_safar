<?php

namespace frontend\controllers;

use common\helpers\CurrencyHelper;
use common\models\City;
use common\models\Hotel;
use common\models\hotel\HotelOrder;
use common\models\hotel\HotelOrderRooms;
use common\models\HotelRoom;
use common\models\OrderHotel;
use common\models\voucher\VoucherLogo;
use frontend\models\form\SignupUserForm;
use frontend\models\User;
use frontend\models\UserDetail;
use kartik\depdrop\DepDropAction;
use Yii;
use frontend\models\form\HotelForm;
use yii\data\ArrayDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use DateTime;
use DateInterval;
use DatePeriod;
use common\models\service\AdditionalService;

class HotelsController extends Controller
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
        $modelHotelForm = new HotelForm();
        $modelHotelForm->load(Yii::$app->request->get(), '');
        $modelHotelForm->collectFilters(Yii::$app->request->get());
        $modelHotelForm->setFilterToSession(Yii::$app->request->get());

        $dataProvider = new ArrayDataProvider([
            'allModels' => $modelHotelForm->find2(),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        Yii::$app->session->set(HotelForm::SESSION_HOTEL_FORM, Yii::$app->request->get());

        return $this->render('index', [
            'modelHotelForm' => $modelHotelForm,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionShow($hotel)
    {
        $this->layout = 'new/main';

        $model = Hotel::find()
            ->where(['slug' => $hotel])
            ->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->render('show', [
            'model' => $model,
            'filterFromSession' => HotelForm::getFilterFromSession(),
            'hotelForm' => new HotelForm(),
            'modelAdditional' => AdditionalService::find()->allHotel(),
        ]);
    }

    public function actionRoom($hotel, $room)
    {
        $this->layout = 'new/main';

        $model = HotelRoom::find()
            ->alias('hr')
            ->leftJoin(Hotel::tableName() . ' as h', 'h.id = hr.hotel_id')
            ->where(['hr.slug' => $room, 'h.slug' => $hotel])
            ->andWhere(['is', 'h.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'hr.is_deleted', new \yii\db\Expression('null')])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->render('room', [
            'model' => $model,
            'sessionHotelForm' => Yii::$app->session->get(HotelForm::SESSION_HOTEL_FORM),
        ]);
    }

    public function actionRooms($hotel)
    {
        $this->layout = 'new/main';

        $model = Hotel::find()
            ->where(['slug' => $hotel])
            ->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->one();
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

        $orderDate = HotelForm::getDateRange(['hotelDate' => Yii::$app->request->get('hotel-date')]);
        $dateFrom = $orderDate['startDate'];
        $dateTo = $orderDate['endDate'];

        $model->room_id = 999999;
        $model->date_from = date('Y-m-d', strtotime($dateFrom));
        $model->date_to = date('Y-m-d', strtotime($dateTo));
        $model->first_name = Yii::$app->request->get('first_name');
        $model->last_name = Yii::$app->request->get('last_name');
        $model->middle_name = Yii::$app->request->get('middle_name');
        $model->phone_booking = Yii::$app->request->get('phone_booking');
        $model->email_booking = Yii::$app->request->get('email_booking');
        $model->adults = Yii::$app->request->get('adults');
        $model->childrens = Yii::$app->request->get('childrens');
        $model->babies = Yii::$app->request->get('babies');

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($model->validate()) {
            if (Yii::$app->user->isGuest) {
                $email = Yii::$app->request->get('email_booking') ?? null;

                if ($email && $user = User::findByEmail($email)) {
                    Yii::$app->user->login($user);
                    $model->user_id = Yii::$app->user->identity->id ?? null;
                } else {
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
                    $model->user_id = (int)$modelSignupUserForm->signup(false, false);
                }
            } else {
                $model->user_id = Yii::$app->user->identity->id;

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
                $modelAdditionalService = new AdditionalService();
                $modelAdditionalService->createOrder($model->id, 'hotel');

                $hotelOrderRooms = $model->getRoomsCollection(Yii::$app->request->get('rooms'));
                foreach ($hotelOrderRooms as $hotelOrderRoom) {
                    (new HotelOrderRooms([
                        'hotel_order_id' => $model->id,
                        'hotel_room_id' => $hotelOrderRoom['hotel_room_id'],
                        'person' => $hotelOrderRoom['person'],
                    ]))->save();
                }

                if (Yii::$app->user->isGuest) {
                    $modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                        ->setEmailAttribute(['modelHotelOrder' => $model, 'password' => $password, 'logo' => $modelVoucherLogo])
                        ->setHtmlTemplate('emailHotelOrderGuest-html')
                        ->sendEmail($model->user);

                    Yii::$app->session->addFlash('success', [
                        'title' => Yii::t('app', 'Ваш заказ почти оформлен'),
                        'body' => Yii::t('app', 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.')
                    ]);

                    return $this->goHome();
                } else {
                    $model->user_id = Yii::$app->user->identity->id;

                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailHotelOrder-html'],
                                ['modelHotelOrder' => $model, 'logo' => $modelVoucherLogo]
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
                }

                return $this->redirect(['/user/hotels/']);
            }
        }
    }

    public function actionPrepareOrderPrice()
    {
        $dataFrom = date('Y-m-d', strtotime(Yii::$app->request->get('date_from')));
        $dataTo = date('Y-m-d', strtotime(Yii::$app->request->get('date_to')));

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

        $isFreeRoom = OrderHotel::find()
            ->where(['hotel_room_id' =>$room->id])
            ->where(['OR',
                ['between', 'check_in_date', $dataFrom, $dataTo],
                ['between', 'check_out_date', $dataFrom, $dataTo]
            ])
            ->count();

        Yii::$app->response->format = Response::FORMAT_JSON;
        return [
            'sumPrice' => CurrencyHelper::convertToCurrentCurrency($sumPrice),
            'isFree' => $isFreeRoom ? 0 : 1,
            '$dataFrom' => $dataFrom,
            '$dataTo' => $dataTo,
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

    public function actionTableRoms($hotelId)
    {
        $modelHotelForm = new HotelForm();
        $modelHotelForm->setFilterToSession(Yii::$app->request->post());

        $model = Hotel::find()
            ->where(['id' => $hotelId])
            ->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Отель не найден');
        }

        return $this->renderPartial('rooms-form', [
            'modelHotel' => $model,
            'filterFromSession' => HotelForm::getFilterFromSession(),
            'hotelForm' => new HotelForm(),
        ]);
    }

}
