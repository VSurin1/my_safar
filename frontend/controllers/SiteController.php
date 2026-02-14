<?php

namespace frontend\controllers;

use common\models\Faq;
use common\models\Order;
use common\models\SeoPages;
use common\models\User;
use common\models\voucher\VoucherLogo;
use common\services\telegram\TelegramNotificationService;
use Yii;
use common\models\Tour;
use common\models\Partner;
use common\models\referral\Referral;
use common\models\MainPageContent;
use common\models\FooterContent;
use common\models\tour\TourCoreCity;
use common\models\transfer\Transfer;
use common\models\visa\VisaView;
use frontend\models\Basket;
use frontend\models\form\ResendVerificationEmailForm;
use frontend\models\form\SendVerifyEmailForm;
use frontend\models\form\SignupAgentForm;
use frontend\models\form\SignupUserForm;
use frontend\models\form\TourForm;
use frontend\models\form\VerifyEmailForm;
use frontend\models\form\VerifyPhoneForm;
use yii\base\InvalidArgumentException;
use yii\db\Exception;
use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\form\PasswordResetRequestForm;
use frontend\models\form\ResetPasswordForm;
use yii\web\Cookie;
use Yii\web\Response;
use common\models\TourCore;
use yii\widgets\ActiveForm;
use frontend\components\behaviors\BootstrapBehavior;
use frontend\models\form\visa\VisaOrderForm;
use frontend\models\form\transfer\TransferForm;
use frontend\models\form\avia\SearchAviaForm;
use DateInterval;
use DateTime;
use yii\helpers\Json;
use yii\web\UploadedFile;
use common\helpers\tour\TourPriceHelper;

/**
 * Site controller
 *
 * @method BootstrapBehavior clearAssets
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup', 'signup-agent'],
                'rules' => [
                    [
                        'actions' => ['signup', 'signup-agent'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            BootstrapBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ]
        ];
    }

    /**
     * Displays homepage.
     *
     * @param $lang
     * @return string|Response
     */
    public function actionIndex($lang = false)
    {
        if ($this->setLang($lang)) {
            $request = Yii::$app->request;
            $previousUrl = $request->referrer;

            if ($previousUrl !== null) {
                return $this->redirect($previousUrl);
            } else {
                return $this->redirect('/');
            }
        }

        $this->clearAssets();
        $this->layout = '@templates/first/layouts/main';

        Yii::$app->response->cookies->remove('flight_switch');
        $cookie = new Cookie(['name' => 'flight_switch', 'value' => 1, 'expire' => time() + 3600]);
        Yii::$app->response->cookies->add($cookie);

        $model = new TourForm(['type_tour' => TourCore::TYPE_TOUR_PILGRIMAGE]);
        $modelPartner = Partner::find()->all();

        $modelFaq = Faq::find()->all();

        $modelMainPageContent = MainPageContent::find()->all();
        $modelSeoContentWithHomePage = SeoPages::findOne(['page' => 'home']);
        $modelSocial = FooterContent::find()->one();

        $modelToursWithSlider = Tour::find()
            ->joinWith('tourCore', false)
            ->where(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tour_core.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(new \yii\db\Expression("CONCAT(tour.start_date, ' ', tour.start_time) >= :now", [':now' => date('Y-m-d H:i:s')]))
            ->orderBy(['tour.start_date' => SORT_ASC, 'tour.start_time' => SORT_ASC])
            ->all();

        $cityTitlesFrom = [];

        foreach ($modelToursWithSlider as $tour) {
            if ($tour->tourCore->tourCoreOneCityFrom && $tour->tourCore->tourCoreOneCityFrom->city->title) {
                $cityTitlesFrom[$tour->tourCore->tourCoreOneCityFrom->city->id] = $tour->tourCore->tourCoreOneCityFrom->city->title;
            }
        }

        $cityTitlesFrom = array_unique($cityTitlesFrom);

        $limitModelToursWithSlider = array_slice($this->sortToursWithDates($modelToursWithSlider), 0, 15);

        $limitModelToursWithList = array_slice($this->sortToursWithDates($modelToursWithSlider), 0, 3);

        $modelTransferWithSlider = Transfer::find()
            ->where(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->all();

        $modelVisaWithSlider = VisaView::find()
            ->where(['is', 'is_deleted', new \yii\db\Expression('null')])
            ->all();

        return $this->render('actions/index/pilgrimage-tours', [
            'model' => $model,
            'modelPartner' => $modelPartner,
            'modelFaq' => $modelFaq,
            'modelVisaOrderForm' => new VisaOrderForm(),
            'modelTransferForm' => new TransferForm(),
            'dataAllGuides' => $this->getDataAllGuides(),
            'modelMainPageContent' => $modelMainPageContent,
            'modelAviaSearchForm' => new SearchAviaForm(),
            'modelSeoContentWithHomePage' => $modelSeoContentWithHomePage,
            'modelSocial' => $modelSocial,
            'modelToursWithSlider' => $limitModelToursWithSlider,
            'modelCitiesTitleFrom' => $cityTitlesFrom,
            'modelTransferWithSlider' => $modelTransferWithSlider,
            'modelVisaWithSlider' => $modelVisaWithSlider,
            'modelToursWithList' => $limitModelToursWithList
        ]);
    }

    public function actionTourCoreCityTo()
    {
        $cityId = Yii::$app->request->post('city_to_id');

        $toursWithCitiesTo = Tour::find()
            ->alias('t')
            ->joinWith(['tourCore tc' => function($q) {
                $q->from(['tc' => 'tour_core']);
            }])
            ->join('INNER JOIN', 'tour_core_city tcc_from', 'tcc_from.tour_core_id = tc.id AND tcc_from.type = 1')
            ->join('INNER JOIN', 'tour_core_city tcc_to', 'tcc_to.tour_core_id = tc.id AND tcc_to.type = 2')
            ->where(['tcc_from.city_id' => $cityId])
            ->andWhere(['IS', 't.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['IS', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(new \yii\db\Expression("CONCAT(t.start_date, ' ', t.start_time) >= :now", [':now' => date('Y-m-d H:i:s')]))
            ->orderBy(['t.start_date' => SORT_ASC, 't.start_time' => SORT_ASC])
            ->all();

        $cityTitlesTo = [];

        foreach ($toursWithCitiesTo as $tour) {
            $cityTo = $tour->tourCore->tourCoreOneCityTo ?? null;
            if ($cityTo && $cityTo->city && $cityTo->city->title) {
                $cityTitlesTo[$cityTo->city->id] = $cityTo->city->title;
            }
        }

        $modelCityToTitles = array_unique($cityTitlesTo);

        return $this->renderAjax('actions/index/main-calendar/list-items-for-cities-to', [
            'modelCityToTitles' => $modelCityToTitles
        ]);
    }

    public function actionRenderLowPriceCalendar()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $cityFromId = Yii::$app->request->post('city_from_id');

        $modelToursWithLowPriceCalendar = Tour::find()
            ->alias('tour')
            ->innerJoin(['tc' => 'tour_core'], 'tc.id = tour.tour_core_id')
            ->innerJoin(['c_from' => 'tour_core_city'], 'c_from.tour_core_id = tc.id AND c_from.type = :typeFrom AND c_from.city_id = :cityFromId', [
                ':typeFrom' => TourCoreCity::TYPE_FROM,
                ':cityFromId' => $cityFromId
            ])
            ->where(['is', 'tour.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(new \yii\db\Expression("CONCAT(tour.start_date, ' ', tour.start_time) >= :now", [
                ':now' => date('Y-m-d H:i:s')
            ]))
            ->orderBy(['tour.start_date' => SORT_ASC, 'tour.start_time' => SORT_ASC])
            ->all();

        $modelToursWithLowPriceCalendar = array_slice($modelToursWithLowPriceCalendar, 0, 15);

        $tourNames = [];
        $links = [];
        $prices = [];
        $labels = [];
        $monthRanges = [];

        $months = $this->getTranslateMonthsWithCalendar();
        $days = $this->getTranslateDaysWithCalendar();

        $currentMonth = null;
        $currentRangeStart = 0;
        $index = 0;

        foreach ($modelToursWithLowPriceCalendar as $itemTour) {
            $tourNames[] = $itemTour->tourCore->title;
            $links[] = Url::to(['tour/view', 'id' => $itemTour->id]);

            $tourPriceHelper = new TourPriceHelper($itemTour, [
                'countAdults' => 2,
                'countChildren' => 0,
                'countBaby' => 0,
                'idRoomTypePlacement' => $itemTour->tourCore->types_room,
                'visaId' => 1,
                'foodId' => 1,
            ]);
            $prices[] = $tourPriceHelper->calculateSalePrice()->getPrice();

            $date = new DateTime($itemTour->start_date);
            $monthNumber = (int)$date->format('m');
            $monthNameEnglish = $date->format('F');
            $dayNameEnglish = $date->format('l');

            $monthRuName = $months[$monthNameEnglish] ?? $monthNameEnglish;
            $dayRuName = $days[$dayNameEnglish] ?? $dayNameEnglish;

            $day = $date->format('d');
            $labels[] = $day . ', ' . $dayRuName;

            if ($currentMonth !== null && $currentMonth !== $monthNumber) {
                $monthRanges[] = [
                    'label' => $currentMonthName,
                    'from' => $currentRangeStart,
                    'to' => $index - 1,
                ];
                $currentRangeStart = $index;
            }

            $currentMonth = $monthNumber;
            $currentMonthName = $monthRuName;
            $index++;
        }

        if ($currentMonth !== null) {
            $monthRanges[] = [
                'label' => $currentMonthName,
                'from' => $currentRangeStart,
                'to' => $index - 1,
            ];
        }

        return compact('labels', 'prices', 'links', 'monthRanges', 'tourNames');
    }

    private function getTranslateMonthsWithCalendar()
    {
        return [
            'January' => 'Январь',
            'February' => 'Февраль',
            'March' => 'Март',
            'April' => 'Апрель',
            'May' => 'Май',
            'June' => 'Июнь',
            'July' => 'Июль',
            'August' => 'Август',
            'September' => 'Сентябрь',
            'October' => 'Октябрь',
            'November' => 'Ноябрь',
            'December' => 'Декабрь',
        ];
    }

    private function getTranslateDaysWithCalendar()
    {
        return [
            'Monday' => 'пн',
            'Tuesday' => 'вт',
            'Wednesday' => 'ср',
            'Thursday' => 'чт',
            'Friday' => 'пт',
            'Saturday' => 'сб',
            'Sunday' => 'вс',
        ];
    }

    public function sortToursWithDates($tours)
    {
        $groupedByDate = [];

        foreach ($tours as $tour) {
            $date = $tour->start_date;
            $groupedByDate[$date][] = $tour;
        }

        $result = [];

        foreach ($groupedByDate as $dateTours) {
            $cores = [];

            foreach ($dateTours as $tour) {
                $cores[$tour->tour_core_id][] = $tour;
            }

            $hasTours = true;
            while ($hasTours) {
                $hasTours = false;
                foreach ($cores as &$coreTours) {
                    if (!empty($coreTours)) {
                        $result[] = array_shift($coreTours);
                        $hasTours = true;
                    }
                }
            }
        }

        return $result;
    }

    private function getDataAllGuides()
    {
        $cacheKey = 'data_all_guides_cache_key';
        $cachedData = Yii::$app->cache->get($cacheKey);

        if ($cachedData !== false) {
           // return $cachedData;
        }

        $dataTour = Tour::find()
            ->alias('t')
            ->joinWith([
                'tourCore AS tc',
                'tourCore.tourCoreTransferRoutes.transfer',
                'tourCore.package',
            ])
            ->orderBy(['t.start_date' => SORT_ASC])
            ->where(['>=', 't.start_date', date('Y-m-d')])
            ->andWhere(['>=', 't.status', Tour::STATUS_ENABLED])
            ->andWhere(['tc.is_flight' => TourCore::IS_FLIGHT])
            ->andWhere(['is', 'tc.is_deleted', new \yii\db\Expression('null')])
            ->andWhere(['is', 't.is_deleted', new \yii\db\Expression('null')])
            ->with(['tourCore', 'tourCore.tourCoreTransferRoutes', 'tourCore.package', 'tourFlightsDeparture'])
            ->limit(7)
            ->all();

        foreach ($dataTour as $key => $itemTour) {
            if ($itemTour) {
                foreach ($itemTour->tourFlightsDeparture as $itemTourFlightsDeparture) {
                    $currentDateTime = new DateTime();
                    $currentDateTime->add(new DateInterval('PT8H'));

                    $dateDeparture = $itemTourFlightsDeparture->date . ' ' . $itemTourFlightsDeparture->dep_time;

                    if ($dateDeparture <= $currentDateTime->format('Y-m-d H:i:s')) {
                        unset($dataTour[$key]);
                    }
                }
            }
        }

        $dataAllGuides = [];
        foreach ($dataTour as $item) {
            $dataAllGuides[] = [
                'item' => $item,
                'guide' => $item->guide ?? $item->tourCore->guide,
            ];
        }

        Yii::$app->cache->set($cacheKey, $dataAllGuides, 3600);


        return $dataAllGuides;
    }

    public function actionAddFaqItems() {
        if (Yii::$app->request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            
            $offset = Yii::$app->request->get('offset');
            $limit = Yii::$app->request->get('limit'); 

            $modelFaq = Faq::find()
                ->where(['category' => 1])
                ->offset($offset)
                ->limit($limit)
                ->all();

            return $this->renderAjax('actions/index/_items', [
                'modelFaq' => $modelFaq,
                'offset' => $offset
            ]);
        }
    }

    /**
     * Displays homepage (Pilgrimage).
     *
     * @return mixed
     */
    public function actionPilgrimageTours()
    {
        $this->layout = 'new-main';
        $model = new TourForm(['type_tour' => TourCore::TYPE_TOUR_PILGRIMAGE]);
        $modelPartner = Partner::find()->all();

        $modelFaq = Faq::find()->all();

        return $this->render('actions/index/pilgrimage-tours', [
            'model' => $model,
            'modelPartner' => $modelPartner,
            'modelFaq' => $modelFaq,
        ]);
    }

    /**
     * Displays homepage (Pilgrimage).
     *
     * @return mixed
     */
    public function actionInternalTours()
    {
        $this->layout = 'new-main';
        $model = new TourForm(['type_tour' => TourCore::TYPE_TOUR_INSIDE]);

        return $this->render('actions/index/internal-tours', [
            'model' => $model,
        ]);
    }

    /**
     * Logs in a user.
     * @param bool|string $alert
     * @return mixed
     */
    public function actionLogin($alert = false)
    {
        $this->layout = 'adminlte/main';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            Basket::deleteAll(['user_id' => Yii::$app->user->identity->id]);
            return $this->response->redirect('/user/');
        } else {
            $model->password = '';

            return $this->render('login', [
                'model' => $model,
                'alert' => $alert
            ]);
        }
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $this->layout = 'adminlte/main';
        $model = new SignupUserForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->addFlash('warning', ['title' => Yii::t('app', 'Регистрация почти завершена'), 'body' => Yii::t('app', 'Перейдите пожалуйста на Вашу почту и подтвердите профиль')]);
        }

        return $this->goHome();
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignupAgent()
    {
        $this->layout = 'adminlte/main';
        $agentModel = new SignupAgentForm();

        if (Yii::$app->request->isAjax && $agentModel->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($agentModel);
        }

        if ($agentModel->load(Yii::$app->request->post()) && $agentModel->signup()) {
            Yii::$app->session->addFlash('warning', ['title' => Yii::t('app', 'Регистрация почти завершена'), 'body' => Yii::t('app', 'Перейдите пожалуйста на Вашу почту и подтвердите профиль')]);
        }

        return $this->goHome();
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $this->layout = 'adminlte/main';

        $model = new PasswordResetRequestForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->sendEmail();

            return $this->goHome();
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        $this->layout = 'adminlte/clear';

        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', ['title' => Yii::t('app', 'Смена пароля'), 'body' => Yii::t('app', 'Пароль изменен.')]);

                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', ['title' => Yii::t('app', 'Смена пароля'), 'body' => Yii::t('app', 'Пароль не изменен.')]);

                return $this->goHome();
            }
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    public function actionVerifyPhone()
    {
        $this->layout = 'adminlte/main';

        $model = new VerifyPhoneForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->confirmPhone()) {
                Yii::$app->session->setFlash('success', ['title' => 'Подтверждение телефона', 'body' => 'Телефон подтвержден']);
                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', ['title' => 'Подтверждение телефона', 'body' => 'К сожалению, мы не можем подтвердить телефон']);
            }
        }

        return $this->render('verifyPhone', [
            'model' => $model,
        ]);
    }

    public function actionSendVerifyEmail()
    {
        $this->layout = 'adminlte/main';

        $model = new SendVerifyEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', ['title' => Yii::t('app', 'Подтвердить E-Mail'), 'body' => Yii::t('app', 'Проверьте свою электронную почту для дальнейших инструкций.')]);

                return $this->goHome();
            } else {
                Yii::$app->session->setFlash('error', ['title' => Yii::t('app', 'Подтвердить E-Mail'), 'body' => Yii::t('app', 'К сожалению, мы не можем сбросить пароль для указанного адреса электронной почты.')]);
            }
        }

        return $this->render('sendVerifyEmail', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmail($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($user = $model->verifyEmail()) {
            if ($user->isAgent()) {
                try {
                    $resultSentMessage = Yii::$app
                        ->mailer
                        ->compose(
                            ['html' => 'agentCheck-html'],
                            ['user' => $user, 'logo' => $modelVoucherLogo]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                        ->setTo($user->email)
                        ->setSubject('Account check at ' . Yii::$app->name)
                        ->send();

                    if (!$resultSentMessage) {
                        Yii::error('Failed to send email');
                    }
                } catch (\Exception $e) {
                    Yii::error('Error sending email');
                }

                Yii::$app->session->addFlash('success', ['title' => Yii::t('app', 'Ваш E-mail был подтвержден!'), 'body' => Yii::t('app', 'Ваш профиль находится на проверке. Вы сможете пользоватся аккаунтом после верефикации. О статусе Вы получите уведомление на email.')]);
            } else {
                Yii::$app->user->login($user);
                Yii::$app->session->addFlash('success', ['title' => Yii::t('app', 'Ваш E-mail был подтвержден!'), 'body' => Yii::t('app', 'Вы успешно подтвердили E-Mail')]);
            }

            $this->sendVerifyTelegramNotification($user);

            Referral::addBonus();

            if ($user->countOrders) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_tour' => '1'])
                    ->all();

                $orders = Order::find()->where(['status' => Order::STATUS_WAIT_MODERATOR, 'user_id' => $user->id])->all();
                foreach ($orders as $order) {
                    $countPeople = current($order->orderItems)->model->number_of_adults
                        + current($order->orderItems)->model->number_of_children;

                    $tour = Tour::findOne(current($order->orderItems)->model->tours['id']);
                    $tour->number_of_seats -= $countPeople;
                    if ($tour->number_of_seats < 1) {
                        $tour->status = Tour::STATUS_DISABLED;
                    }                    
                    $tour->save(false);
                }

                foreach ($managers as $item) {
                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailManagerTourOrder-html'],
                                ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo($item->email)
                            ->setSubject('Новый заказ тура')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }
            } elseif ($user->countTransfers) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_transfer' => '1'])
                    ->all();

                foreach ($managers as $item) {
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
            } elseif ($user->countVisaOrder) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_visa' => '1'])
                    ->all();

                foreach ($managers as $item) {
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

            return $this->goHome();
        }

        Yii::$app->session->addFlash('error', ['title' => Yii::t('app', 'Подтверждение аккаунта'), 'body' => Yii::t('app', 'К сожалению, мы не можем подтвердить ваш аккаунт с помощью предоставленного токена.')]);
        return $this->goHome();
    }

    /**
     * Verify register user in admin panel
     *
     * @param string $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmailRegistryUser($token)
    {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if ($user = $model->verifyEmailAdminRegistryUser()) {
            Yii::$app->user->login($user);
            Yii::$app->session->addFlash('success', ['title' => Yii::t('app', 'Ваш E-mail был подтвержден!'), 'body' => Yii::t('app', 'Вы успешно подтвердили E-Mail')]);

            Referral::addBonus();

            if ($user->countOrders) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_tour' => '1'])
                    ->all();

                $orders = Order::find()->where(['status' => Order::STATUS_WAIT_MODERATOR, 'user_id' => $user->id])->all();
                foreach ($orders as $order) {
                    $countPeople = current($order->orderItems)->model->number_of_adults
                        + current($order->orderItems)->model->number_of_children;

                    $tour = Tour::findOne(current($order->orderItems)->model->tours['id']);
                    $tour->number_of_seats -= $countPeople;
                    if ($tour->number_of_seats < 1) {
                        $tour->status = Tour::STATUS_DISABLED;
                    }
                    $tour->save(false);
                }

                foreach ($managers as $item) {
                    try {
                        $resultSentMessage = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailManagerTourOrder-html'],
                                ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo($item->email)
                            ->setSubject('Новый заказ тура')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }
            } elseif ($user->countTransfers) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_transfer' => '1'])
                    ->all();

                foreach ($managers as $item) {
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
            } elseif ($user->countVisaOrder) {
                $managers = \common\models\User::find()->joinWith(['userDetail', 'roles'])
                    ->andFilterWhere(['like', '{{%auth_item}}.name', 'manager'])
                    ->andFilterWhere(['{{%user}}.send_mail_visa' => '1'])
                    ->all();

                foreach ($managers as $item) {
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

            return $this->goHome();
        }

        Yii::$app->session->addFlash('error', ['title' => Yii::t('app', 'Подтверждение аккаунта'), 'body' => Yii::t('app', 'К сожалению, мы не можем подтвердить ваш аккаунт с помощью предоставленного токена.')]);
        return $this->goHome();
    }

    /**
     * Verify email address with after check agent
     *
     * @param string $token
     * @return Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmailAfterCheckAgent($token) {

        $user = User::findOne(['verification_token' => $token]);

        if (!$user) {
            throw new InvalidArgumentException('Wrong verify email token.');
        }

        if ($user->isAgent()) {
            if (Yii::$app->user->login($user)) {
                return $this->redirect(['user/index']);
            } else {
                Yii::$app->session->addFlash('error', ['title' => Yii::t('app', 'Подтверждение аккаунта'), 'body' => Yii::t('app', 'К сожалению, мы не можем подтвердить ваш аккаунт с помощью предоставленного токена.')]);
                return $this->goHome();
            }
        } 
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', ['title' => 'Верификация E-Mail', 'body' => 'Проверьте свою электронную почту для дальнейших инструкций.']);
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', ['title' => 'Верификация E-Mail', 'body' => 'К сожалению, мы не можем отправить письмо повторно для указанного Email.']);
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }

    public function actionSetCurrency()
    {
        $session = Yii::$app->session;
        $currency = 'usd';

        if (Yii::$app->request->post('currency') == 'KGS') {
            $currency = 'kgs';
        } elseif (Yii::$app->request->post('currency') == 'KZT') {
            $currency = 'kzt';
        } elseif (Yii::$app->request->post('currency') == 'UZS') {
            $currency = 'uzs';
        } elseif (Yii::$app->request->post('currency') == 'RUB') {
            $currency = 'rub';
        }

        $session->set('currency', $currency);
    }

    public function actionCheckIsAuth()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        return [
            'result' => !Yii::$app->user->isGuest
        ];
    }

    public function actionPrevention()
    {
        if (!getenv('PREVENTION')) {
            return $this->redirect('/');
        }

        throw new Exception('Идут технические работы');
    }

    public function actionUploadImage()
    {
        $file = UploadedFile::getInstanceByName('file');

        if ($file && $file->tempName) {
            $uploadPath = Yii::getAlias('@webroot/temp/');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $filename = uniqid() . '.' . $file->extension;
            if ($file->saveAs($uploadPath . $filename)) {
                return Json::encode(['success' => true, 'filename' => $filename]);
            }
        }

        return Json::encode(['success' => false]);
    }

    /**
     * @param $lang
     * @return bool
     */
    private function setLang($lang): bool
    {
        if (!$lang) {
            return false;
        }

        $session = Yii::$app->session;
        $session->set('lang', $lang);

        return true;
    }

    private function sendVerifyTelegramNotification($user)
    {
        if (empty($user->telegram_id)) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();
        $telegramNotificationService->sendMessage([
            "type" => "telegram",
            "chatId" => $user->telegram_id,
            "title" => "Регистрация завершена",
            "description" => "Аккаунт готов к использованию",
        ]);
    }
}
