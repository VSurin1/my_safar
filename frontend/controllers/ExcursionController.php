<?php


namespace frontend\controllers;


use common\helpers\CurrencyHelper;
use common\models\City;
use common\models\Country;
use common\models\Excursion;
use common\models\excursion\ExcursionDaysInfo;
use common\models\ExcursionRequest;
use common\models\RBAC;
use common\models\User;
use DateTime;
use frontend\components\behaviors\BootstrapBehavior;
use frontend\models\form\SignupUserForm;
use frontend\models\UserDetail;
use Yii;
use yii\base\BaseObject;
use yii\web\Controller;
use yii\helpers\Json;
use Exception;

class ExcursionController extends Controller
{
    const RESERV = 0;
    const ACTICE = 1;
    const UNDEFINED = 2;

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            BootstrapBehavior::class,
        ];
    }

    protected function findModel($id)
    {
        if (($model = Excursion::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionIndex()
    {
        $this->layout = 'excursion_index';

        $country_id = Yii::$app->request->get('country');
        $city_id = Yii::$app->request->get('city');


        $query = Excursion::find();

        if ($country_id) {
            $query->where(['country_id' => $country_id]);
        }

        if ($city_id) {
            $query->where(['city_id' => $city_id]);
        }

        $category = Yii::$app->request->get('category');
        if (isset($category) && $category != 'all') {

            if ($category == 'individual') {
                $category = 1;
            }

            if ($category == 'group') {
                $category = 2;
            }

            $query->where(['category' => $category]);
        }

        $query->andWhere(['is', 'is_deleted', new \yii\db\Expression('null')]);

        $pagination = new \yii\data\Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 12,
        ]);

        $excursions = $query->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return $this->render('index', [
            'excursions' => $excursions,
            'pagination' => $pagination,
            'country' => Country::getCountryTitle($country_id),
            'city' => City::getCityTitle($city_id),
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

        $html = '';
        foreach ($cities as $city) {
            $html .= '
                <li class="column-days__item column-excursions__item checkbox checkbox--right">
                    <div class="checkbox__content" data-city_id="' . $city->id . '">' . $city->title . '</div>
                </li>           
            ';
        }

        if (empty($cities)) {
            $html = '
                <li class="column-days__item column-excursions__item checkbox checkbox--right">
                    <div class="checkbox__content">Ненайдено</div>
                </li>           
            ';
        }

        return Json::encode([
            'html' => $html,
        ]);
    }

    /**
     * @return mixed
     */
    public function actionView($id)
    {
        $excursion = $this->findModel($id);

        $this->layout = 'excursion';
        return $this->render('view', compact('excursion'));
    }

    public function actionGetExcursion()
    {
        $excursion_id = Yii::$app->request->get('excursion_id');
        $date = Yii::$app->request->get('date');

        $excursion = Excursion::findOne(['id' => $excursion_id]);

        return Json::encode([
            'excursion' => $excursion,
            'price' => CurrencyHelper::convertToCurrentCurrency($excursion->getPriceByDate($date)),
            'excursion_image' => $excursion->getImageLink(),
            'date' => $date
        ]);
    }

    public function actionSaveRequests()
    {
        $model = new ExcursionRequest();
        $user = User::find()->where(['email' => Yii::$app->request->get('email')])->one();

        if (Yii::$app->user->isGuest) {
            if (!$user) {
                $password = bin2hex(random_bytes(8));
                $user = new User();
                $user->auth_key = Yii::$app->security->generateRandomString();
                $user->username = Yii::$app->request->get('full_name');
                $user->email = Yii::$app->request->get('email');
                $user->password = $password;
                $user->status = User::STATUS_INACTIVE;
                $user->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
                $user->generateReferralLink();

                $userDetail = new UserDetail();
                $userDetail->full_name = $user->username;
                $fullNameInParts = explode(' ', $user->username);
                $userDetail->first_name = $fullNameInParts[1];
                $userDetail->last_name = $fullNameInParts[0];
                $userDetail->middle_name = $fullNameInParts[2];
                $userDetail->date_of_birth = $user->date_of_birth ?? '';
                $userDetail->gender = $user->gender ?? '';
                $userDetail->phone = Yii::$app->request->get('phone');
                $userDetail->img = $user->img ?? '';
                $userDetail->phone_verification_code = rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
                if (isset($signup->position)) {
                    $userDetail->position = $signup->position;
                }

                $user->save();
                $user->link('userDetail', $userDetail);
                Yii::$app->authManager->assign(Yii::$app->authManager->getRole(RBAC::ROLE_USER), $user->id);
            }
        }

        $model->excursion_id = Yii::$app->request->get('excursion_id');
        $model->date = date('Y.m.d H:i:s', strtotime(Yii::$app->request->get('date')));
        $model->user_id = $user->id;
        $model->users = Yii::$app->request->get('users');
        $model->email = Yii::$app->request->get('email');
        $model->phone = Yii::$app->request->get('phone');
        $model->status = $model::STATUS_WAIT_MODERATOR;
        $model->save();

        if (Yii::$app->user->isGuest) {
            $sendEmail = new SignupUserForm();
            $sendEmail->email = $user->email;
            $sendEmail->password = $password;
            $sendEmail->setSubjectMessage('Ваш заказ оформлен')
                ->setEmailAttribute(['modelExcursionRequest' => $model, 'password' => $password])
                ->setHtmlTemplate('emailExcursionOrderGuest-html')
                ->sendEmail($user);

            Yii::$app->session->addFlash('success', [
                'title' => 'Ваш заказ почти оформлен',
                'body' => 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.'
            ]);

            return $this->goHome();
        } else {
            $model->user_id = Yii::$app->user->identity->id;

            try {
                $resultSentMessage = Yii::$app
                    ->mailer
                    ->compose(
                        ['html' => 'emailExcursionOrder-html'],
                        ['modelExcursionRequest' => $model]
                    )
                    ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                    ->setTo(Yii::$app->user->identity->email)
                    ->setSubject('Заказ экскурсии')
                    ->send();

                if (!$resultSentMessage) {
                    Yii::error('Failed to send email');
                }
            } catch (\Exception $e) {
                Yii::error('Error sending email');
            }
        }

        return $this->redirect(['user/excursions']);
    }

    public function actionGetCalendarDays()
    {
        $excursion_id = Yii::$app->request->get('excursion_id');
        $excursion = Excursion::findOne(['id' => $excursion_id]);

        $prev = Yii::$app->request->get('prev');
        $next = Yii::$app->request->get('next');
        $dataParams = [
            'date' => date('d.m.Y'),
            'price' => $excursion->getPriceWithDiscount()
        ];

        $mounths = $this->getMounth($dataParams, $excursion_id, $prev, $next);
        $html = $this->renderPartial('@app/views/excursion/_calendar', [
            'mounths' => $mounths,
            'currency' => CurrencyHelper::getCurrentCurrency()
        ]);

        return Json::encode([
            'prev' => $this->isPrev($mounths, $next),
            'html' => $html
        ]);
    }

    public function getMounth($dataParams, $excursion_id, $prev = null, $next = null)
    {

        $monthNames = $this->getMountsTitle();

        if ($prev) {
            $currentMonth = date('m', strtotime($prev));
            $currentMonth -= 2;

            $currentYear = date('Y', strtotime($prev));
            $currentNextYear = date('Y', strtotime($prev));

            if ($currentMonth < 1) {
                $currentMonth = 12;
                $currentYear -= 1;
            }
        } elseif ($next) {
            $currentMonth = date('m', strtotime($next));
            $currentMonth += 1;

            $currentYear = date('Y', strtotime($next));
            $currentNextYear = date('Y', strtotime($next));
            if ($currentMonth > 11) {
                $currentNextYear += 1;             
            }

            if ($currentMonth > 12) {
                $currentYear += 1;
                $currentMonth = 1;
            }
        } else {
            $currentMonth = date('m');
            $currentNextYear = date('Y') + 1;
            $currentYear = date('Y');
        }

        $currentMonth = sprintf('%02d', $currentMonth);

        $numDaysInCurrentMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
        $firstDayOfNextMonth = date("$currentNextYear-m-d", strtotime('first day of next month', strtotime("$currentYear-$currentMonth-01")));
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
}
