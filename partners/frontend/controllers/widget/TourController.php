<?php

namespace partners\frontend\controllers\widget;

use common\components\payments\freedompay\FreedomPay;
use common\models\OrderItem;
use common\models\OrderPackage;
use common\models\OrderTourist;
use common\models\RoomTypePlacement;
use common\models\Tour;
use common\models\UserDetail;
use frontend\models\PartnerTeamMember;
use kartik\mpdf\Pdf;
use partners\frontend\models\search\TourSearch;
use common\models\Order;
use common\models\DynamicFormModel;
use Yii;
use yii\db\Query;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\base\Model;
use yii\web\UploadedFile;
use frontend\models\User;
use partners\frontend\models\User as PaUser;

/**
 * TourController
 */
class TourController extends Controller
{
    private $customerUserEmail;
    private $customerUserPhone;
    private $pathUploads;
    private $pathUploadsVouchers;
    private $pathUploadsPasports;

    private $widgetSite = 'http://jazeera.widget.loc/';

    public function actions()
    {
        $this->layout = '/widget/main';
        $this->pathUploads = Yii::getAlias('@frontend') . '/web/uploads';
        $this->pathUploadsVouchers = $this->pathUploads . '/vouchers';
        $this->pathUploadsPasports = $this->pathUploads . '/passports';
    }

    /**
     * @return string
     */
    public function actionIndex(): string
    {
        $searchModel = new TourSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->post());

        $hotels = [];
        $partner = false;
        foreach ($dataProvider->getModels() as $model) {
            if (!$partner) {
                $partner = $model->tourCore->partner;
            }

            if (!$partner->checkSelle()) {
                return $this->render('need_pay');
            }

            foreach ($model->tourCore->tourHotels as $tourHotel) {
                $hotels[] = $tourHotel->hotel;
            }
        }

        $data = [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'linkImageDir' => Yii::$app->params['widgetSiteUrl'] . '/images/pages/widget/common',
            'days' => $this->getDays($searchModel->from_city, $searchModel->form_tour_id),
            'hotels' => $hotels,
            'allTemperatureMekka' => $this->getTemperatureMekka(),
            'allTemperatureMedina' => $this->getTemperatureMedina(),
        ];

        if (Yii::$app->request->get('page')) {
            return $this->render('_list_tour', $data);
        }

        return $this->render('index', $data);
    }

    /**
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionCheckout($id): string
    {
        $post = Yii::$app->request->post();

        $tour = $this->findModel($id);
        $roomTypePlacement = RoomTypePlacement::findOne($post['typeRoom']);

        return $this->render('checkout', [
            'tour' => $tour,
            'touristCount' => $post['touristCount'] ?? 1,
            'linkImageDir' => Yii::$app->params['widgetSiteUrl'] . '/images/pages/widget/common',
            'roomTypePlacement' => $roomTypePlacement,
        ]);
    }

    /**
     * @param $id
     * @return string
     * @throws NotFoundHttpException
     */
    public function actionView($id): string
    {
        $post = Yii::$app->request->post();

        $tour = $this->findModel($id);
        $roomTypePlacement = RoomTypePlacement::findOne($post['typeRoom']);

        $tourImages = [
            'main' => Yii::$app->params['frontSite'] . '/uploads/tour_core/'.$tour->tourCore->id.'/' . $tour->tourCore->img,
            'gallery' => array_map(function($item) use ($tour) {
                return Yii::$app->params['frontSite'] . '/uploads/tour_core/'.$tour->tourCore->id.'/' . $item->src;
            }, $tour->tourCore->tourCoreGallery),
        ];

        return $this->render('view', [
            'tour' => $tour,
            'tourImages' => $tourImages,
            'roomTypePlacement' => $roomTypePlacement,
        ]);
    }

    public function actionOrder()
    {
        $this->customerUserEmail = Yii::$app->request->post('OrderCustomer')['email'];
        $this->customerUserPhone = Yii::$app->request->post('OrderCustomer')['phone'];

        $modelPartnerUser = PaUser::findByEmail($this->customerUserEmail);
        $modelPartnerTeamMember = false;
        if ($modelPartnerUser) {
            $modelPartnerTeamMember = PartnerTeamMember::find()->where(['member_id' => $modelPartnerUser->id])->one();
        }

        $order = Order::findByEmail($this->customerUserEmail);

        $modeUser = User::findByEmail($this->customerUserEmail);

        if (!$modeUser) {
            $modeUser = new User();
            $modeUser->username = $this->customerUserEmail;
            $modeUser->email = $this->customerUserEmail;
            $modeUser->setPassword('sads@!asdrtxc4512dfggf');
            $modeUser->generateAuthKey();
            $modeUser->generateEmailVerificationToken();
            $modeUser->generateReferralLink();
            $modeUser->save(false);

            $modelUserDetail = new UserDetail();
            $modelUserDetail->user_id = $modeUser->id;
            $modelUserDetail->phone = $this->customerUserPhone;
            $modelUserDetail->save(false);
        }

        $tour = Tour::findOne(Yii::$app->request->post('InfoTour')['tour_id']);

        $newOrder = new Order([
            'user_id' => $modeUser->id,
            'email' => $this->customerUserEmail,
            'status' => $order ? Order::STATUS_WAIT_MODERATOR : Order::STATUS_WAIT_CONFIRM_EMAIL,
            'price_source' => 0,
            'price' => 0,
            'rate' => 1,
            'tour_core_id' => $tour->tourCore->id,
            'order_from_widget' => Order::ORDER_FROM_WIDGET,
        ]);
        if ($modelPartnerTeamMember) {
            $newOrder->status = Order::STATUS_WAIT_MODERATOR;
        }
        $newOrder->save();
        $newOrder->user_id = $modeUser->id;
        $newOrder->update(false);

        $modelOrderPackage = new OrderPackage([
            'order_id' => $newOrder->id,
            'package_id' => $tour->tourCore->package->id,
            'number_of_adults' => 1,
            'number_of_children' => 0,
            'number_of_baby' => 0,
            'types_room' => 1,
        ]);
        $modelOrderPackage->save();

        $dataOrder = [
            'id' => $newOrder->id,
            'quantity' => 1,
            'price' => null,
            'number_of_adults' => 1,
            'number_of_children' => 0,
            'number_of_baby' => 0,
            'transfers' => [

            ],
            'tours' => [
                'id' => $tour->id,
                'tour_core_id' => $tour->tourCore->id
            ]
        ];

        $modelOrderItem = new OrderItem([
            'order_id' => $newOrder->id,
            'class' => 'common\models\TourBasket',
            'data' => json_encode($dataOrder),
        ]);
        $modelOrderItem->save();

        $modelOrderTourist = [new OrderTourist()];
        $modelOrderTourist = DynamicFormModel::createMultiple(OrderTourist::classname(), $modelOrderTourist);
        Model::loadMultiple($modelOrderTourist, Yii::$app->request->post(), 'OrderTourist');
        /* @var $item OrderTourist */
        foreach ($modelOrderTourist as $key => &$item) {
            $item->order_id = $newOrder->id;

            $item->imageFile = UploadedFile::getInstance($item, "[$key]imageFile");
            $item->upload($newOrder);

            $item->passportFile = UploadedFile::getInstance($item, "[$key]passportFile");
            $item->uploadPassport($newOrder);
        }

        foreach ($modelOrderTourist as $model) {
            $model->save();
        }

        if (!$order && !$modelPartnerTeamMember) {
            $this->sendMailForGuest($newOrder);
        } else {
            $this->sendMailOrderDetail();
        }
    }

    private function sendMailOrderDetail()
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/tour/email-order'],
                    ['linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail']
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->customerUserEmail)
                ->setSubject('Детали заказа тура')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }

    private function sendMailForGuest(Order $order)
    {
        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'widget/tour/email-confirmation'],
                    [
                        'linkImageDir' => Yii::$app->params['widgetSiteUrl2'] . '/images/pages/widget/common/mail',
                        'linkConfirm' => Url::to(['widget/tour/confirm-email',
                            'order_id' => $order->id,
                            'email' => $this->customerUserEmail,
                        ], true)
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($this->customerUserEmail)
                ->setSubject('Ваш заказ почти оформлен')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email:. Class: ' . __CLASS__ . ', Function: ' . __FUNCTION__);
        }
    }

    public function actionConfirmEmail($order_id, $email)
    {
        $this->customerUserEmail = $email;

        $order = Order::findOne($order_id);
        $order->confirmEmail();
        $this->sendMailOrderDetail();

        return $this->redirect($this->widgetSite);
    }

    public function actionPayment($order_id, $email): string
    {
        $userPhone = '+380661111111';

        return $this->render('payment', [
            'freedomPay' => new FreedomPay([
                'baseUrl' => Url::to(['check-pay'], true),
                'amount' => 1212,
                'userPhone' => $userPhone,
                'email' => $email,
                'orderId' => $order_id,
                'description' => 'Оплата тура',
            ])
        ]);
    }

    public function actionDownloadVoucher($id, $file)
    {
        $modelOrder = $this->findModelOrder($id);

        $pathFile = $this->pathUploadsVouchers . '/' . $modelOrder->id;

        if (!is_dir($pathFile)) {
            return $this->redirect($this->widgetSite);
        }

        $file = $pathFile . '/' . $file;

        if (file_exists($file)) {
            if (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($file));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            // читаем файл и отправляем его пользователю
            if ($fd = fopen($file, 'rb')) {
                while (!feof($fd)) {
                    print fread($fd, 1024);
                }
                fclose($fd);
            }
            exit;
        }
    }

    /**
     * Отримання кількості днів
     * @param $from_id
     * @param $form_tour_id
     * @return array
     */
    public function getDays($from_id, $form_tour_id)
    {
        $query = (new Query());
        $query->select('tour_core.id, tour_core.number_of_nights as days');
        $query->from('tour_core_city');
        $query->leftJoin('tour_core', 'tour_core.id = tour_core_city.tour_core_id');

        if ($from_id) {
            $cityIds = [$from_id];
            $query->where(['and', ['in', 'city_id', $cityIds]]);
        } else {
            if ($from_id) {
                $cityIds = [$from_id];
                $query->where(['and',
                    ['in', 'city_id', $cityIds],
                    ['tour_core.from_city_id' => $from_id],
                ]);
            }
        }

        $query->groupBy('number_of_nights');

        return $query->all();
    }

    public function getTemperatureMedina()
    {
        $urlMedina = 'https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/Medina?unitGroup=metric&key=E5ME28YTCEGU9DFSHFQJ3NBUS&contentType=json';

        $jsonTemperatureMedina = file_get_contents($urlMedina);

        if ($jsonTemperatureMedina !== false) {
            $weatherDataMedina = json_decode($jsonTemperatureMedina, true);

            if (isset($weatherDataMedina['days'])) {
                $temperatureMedina = $weatherDataMedina['days'];
            } else {
                return 'Temperature data not found.';
            }
        } else {
            return 'Failed to fetch weather data.';
        }

        return $temperatureMedina;
    }

    public function getTemperatureMekka()
    {
        $urlMekka = 'https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/Mekka?unitGroup=metric&key=E5ME28YTCEGU9DFSHFQJ3NBUS&contentType=json';

        $jsonTemperatureMekka = file_get_contents($urlMekka);

        if ($jsonTemperatureMekka !== false) {
            $weatherDataMekka = json_decode($jsonTemperatureMekka, true);

            if (isset($weatherDataMekka['days'])) {
                $temperatureMekka = $weatherDataMekka['days'];
            } else {
                return 'Temperature data not found.';
            }
        } else {
            return 'Failed to fetch weather data.';
        }

        return $temperatureMekka;
    }

    /**
     * @param $id
     * @return Tour|null
     * @throws NotFoundHttpException
     */
    protected function findModel($id): ?Tour
    {
        if (($model = Tour::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * @param $id
     * @return Order|null
     * @throws NotFoundHttpException
     */
    protected function findModelOrder($id): ?Order
    {
        if (($model = Order::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}