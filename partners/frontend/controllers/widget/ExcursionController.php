<?php

namespace partners\frontend\controllers\widget;

use common\models\City;
use common\models\ExcursionRequest;
use common\models\User;
use yii\helpers\Url;
use frontend\models\UserDetail;
use Yii;
use common\models\Excursion;
use partners\frontend\models\search\ExcursionSearch;
use common\helpers\CurrencyHelper;
use common\models\excursion\ExcursionGallery;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use DateTime;

/**
 * ExcursionController
 */
class ExcursionController extends Controller
{
    const RESERV = 0;
    const ACTICE = 1;
    const UNDEFINED = 2;

    public function actions()
    {
        $this->layout = '/widget/main';
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $searchModel = new ExcursionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionListExcursion()
    {
        $searchModel = new ExcursionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('_list_post', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $excursion = $this->findModel($id);
        return $this->render('view', [
            'excursion' => $excursion,
            'gallery' => ExcursionGallery::getExcursionGallery($excursion->id)
        ]);
    }

    /**
     * @param $id
     * @return string
     */
    public function actionCheckout($id): string
    {
        $excursion = $this->findModel($id);
        return $this->render('checkout', ['excursion' => $excursion]);
    }

    public function actionOrder()
    {
        $password = bin2hex(random_bytes(8));
        $user = new User();
        $user->auth_key = Yii::$app->security->generateRandomString();
        $user->username = Yii::$app->request->post('fio');
        $user->email = Yii::$app->request->post('email');
        $user->password = $password;
        $user->status = User::STATUS_INACTIVE;
        $user->verification_token = Yii::$app->security->generateRandomString() . '_' . time();

        $userDetail = new UserDetail();
        $userDetail->full_name = $user->username;
        $userDetail->date_of_birth = $user->date_of_birth ?? '';
        $userDetail->gender = $user->gender ?? '';
        $userDetail->phone = Yii::$app->request->post('phone');
        $userDetail->img = $user->img ?? '';
        $userDetail->phone_verification_code = rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        if (isset($signup->position)) {
            $userDetail->position = $signup->position;
        }

        $user->save();
        $user->link('userDetail', $userDetail);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/excursion/email-confirmation'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkConfirm' => Url::to(['widget/excursion/confirm-order'], true)
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($user->email)
                ->setSubject('Ваш заказ почти оформлен')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }

        $model = new ExcursionRequest();
        $model->excursion_id = Yii::$app->request->post('excursion_id');
        $model->date = date('Y.m.d H:i:s', strtotime(date('Y.m.d')));
        $model->users = Yii::$app->request->post('fio');
        $model->name = Yii::$app->request->post('fio');
        $model->email = Yii::$app->request->post('email');
        $model->phone = Yii::$app->request->post('phone');
        $model->status = $model::STATUS_WAIT_PAID;

        return Json::encode([
            'status' => $model->save(),
            'mmmm' => $model->getErrors(),
        ]);
    }

    public function actionConfirmOrder()
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/excursion/email-order'],
                    ['linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail']
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo('vsurin.upitel@gmail.com')
                ->setSubject('Детали заказа екскурсии')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/excursion/email-payment'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkPayment' => Url::to(['widget/excursion/payment'], true)
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo('vsurin.upitel@gmail.com')
                ->setSubject('Оплата заказа екскурсии')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }

    public function actionPayment()
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/excursion/email-voucher'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkVoucher' => Url::to(['widget/excursion/download-voucher'], true)
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo('vsurin.upitel@gmail.com')
                ->setSubject('Ваучер екскурсии')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }

    public function actionDownloadVoucher()
    {
        return 12313;
    }

    public function actionGetCalendarDays()
    {
        $excursion_id = Yii::$app->request->get('excursion_id');
        $excursion = Excursion::findOne(['id' => $excursion_id]);

        $prev = Yii::$app->request->get('prev');
        $next = Yii::$app->request->get('next');
        $dataParams = [
            'date' => date('d.m.Y'),
            'price' => round($excursion->price - $excursion->discount)
        ];

        $mounths = $this->getMounth($dataParams, $excursion_id, $prev, $next);
        $html = $this->renderPartial('_calendar', [
            'mounths' => $mounths,
            'currency' => CurrencyHelper::getCurrentCurrency()
        ]);

        return Json::encode([
            'prev' => $this->isPrev($mounths, $next),
            'html' => $html
        ]);
    }

    public function actionGetLocations()
    {
        $request = Yii::$app->request->get();

        $cities = City::find()
            ->alias('c')
            ->rightJoin('excursion', 'excursion.city_id = c.id')
            ->where(['like', 'c.title', $request['value']])
            ->all();

        return $this->render('_resul_search_field', ['cities' => $cities]);
    }

    public function getMounth($dataParams, $excursion_id, $prev = null, $next = null)
    {
        $monthNames = $this->getMountsTitle();

        if ($prev) {
            $currentMonth = date('m', strtotime($prev));
            $currentMonth -= 2;
        } elseif (isset($next)) {
            $currentMonth = date('m', strtotime($next));
            $currentMonth += 1;
        } else {
            $currentMonth = date('m');
        }

        $currentYear = date('Y');
        $currentMonth = sprintf('%02d', $currentMonth);

        $numDaysInCurrentMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $firstDayOfNextMonth = date('Y-m-d', strtotime('first day of next month', strtotime("$currentYear-$currentMonth-01")));
        $nextMonth = date('m', strtotime($firstDayOfNextMonth));
        $nextYear = date('Y', strtotime($firstDayOfNextMonth));
        $numDaysInNextMonth = cal_days_in_month(CAL_GREGORIAN, $nextMonth, $nextYear);
        $excursion = Excursion::findOne($excursion_id);

        $data = [];
        $mounts[] = [
            'year' => $currentYear,
            'month' => $currentMonth,
            'days' => $numDaysInCurrentMonth,
            'type' => 'current'
        ];

        $mounts[] = [
            'year' => $nextYear,
            'month' => $nextMonth,
            'days' => $numDaysInNextMonth,
            'type' => 'next'
        ];

        foreach ($mounts as $item) {

            for ($i = 1; $i <= $item['days']; $i++) {

                $day = date('d', strtotime("{$item['year']}-{$item['month']}-$i"));
                $fullDate = date('d.m.Y', strtotime("{$item['year']}-{$item['month']}-$i"));
                $week = date('W', strtotime("{$item['year']}-{$item['month']}-$i"));
                $dayOfWeek = date('N', strtotime("{$item['year']}-{$item['month']}-$i"));

                if (!isset($data[$item['type']]['weeks'][$week])) {
                    $data[$item['type']]['weeks'][$week] = array_fill(1, 7, [
                        'full_date' => $fullDate,
                        'status' => $this::UNDEFINED,
                    ]);
                }

                $date1 = DateTime::createFromFormat('d.m.Y', $fullDate);
                $date2 = DateTime::createFromFormat('d.m.Y', $dataParams['date']);

                if ($date1 > $date2) {
                    $status = $this::ACTICE;
                    $price = $dataParams['price'];
                } else {
                    $status = $this::RESERV;
                    $price = 0;
                }

                $excursionPrice = Excursion::checkExcursionPrice($fullDate, $excursion);
                $data[$item['type']]['year'] = $item['year'];
                $data[$item['type']]['month'] = $monthNames[$item['month']];
                $data[$item['type']]['month_num'] = $item['month'];
                $data[$item['type']]['weeks'][$week][$dayOfWeek] = [
                    'date' => $day,
                    'full_date' => $fullDate,
                    'status' => $status,
                    'price' => CurrencyHelper::convertToCurrentCurrency($excursionPrice)
                ];
            }
        }

        return [
            'current' => $data['current'],
            'next' => $data['next'],
        ];

    }

    public function getMountsTitle()
    {
        return [
            '01' => 'Январь',
            '02' => 'Февраль',
            '03' => 'Март',
            '04' => 'Апрель',
            '05' => 'Май',
            '06' => 'Июнь',
            '07' => 'Июль',
            '08' => 'Август',
            '09' => 'Сентябрь',
            '10' => 'Октябрь',
            '11' => 'Ноябрь',
            '12' => 'Декабрь'
        ];
    }

    public function isPrev($mounths, $next)
    {
        $month = date('m');

        if ($mounths["current"]["month_num"] > $month) {
            return 1;
        }

        return 0;
    }

    /**
     * @param $id
     * @return Excursion|null
     * @throws NotFoundHttpException
     */
    protected function findModel($id): ?Excursion
    {
        if (($model = Excursion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}