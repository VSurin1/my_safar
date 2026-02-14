<?php


namespace frontend\controllers;

use backend\models\search\Tour;
use common\helpers\TextHelper;
use common\helpers\tour\OrderHelper;
use common\models\service\AdditionalService;
use common\services\telegram\TelegramNotificationService;
use frontend\models\BasketTourist;
use Yii;
use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\web\Controller;
use common\models\Order;
use frontend\models\Basket;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use common\models\OrderTourist;
use common\models\OrderCustomer;
use common\models\OrderNote;
use yii\base\Model;
use yii\web\Response;
use yii\web\UploadedFile;
use common\models\LoginForm;
use frontend\components\behaviors\BootstrapBehavior;

class BasketController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['post'],
                    'delete' => ['post'],
                ],
            ],
            BootstrapBehavior::class,
        ];
    }

    public function actionHasUser()
    {
        if (!Yii::$app->user->isGuest) {
            return '2';
        }
        $user = \frontend\models\User::findByEmail(Yii::$app->request->post('email'));
        return !empty($user) ? '1' : '0';
    }

    public function actionIndex()
    {
        try {
            return $this->pageBasket();
        } catch (\Exception $e) {
            return $this->goBack(Yii::$app->request->referrer);
        }
    }

    /**
     * @throws \yii\httpclient\Exception
     * @throws InvalidConfigException
     */
    private function pageBasket()
    {
        $this->clearAssets();
        $this->layout = 'template_first/main';

        $basket = Yii::$app->basket->getFromAny();
        $model = new Order(['scenario' => (Yii::$app->user->isGuest ? Order::SCENARIO_GUEST : Order::SCENARIO_USER)]);
        $modelOrderCustomer = new OrderCustomer();
        $loginForm = new LoginForm();

        $isValidateOrderCustomer = $modelOrderCustomer->load(Yii::$app->request->post());
        if (!Yii::$app->user->isGuest) {
            $modelOrderCustomer = new OrderCustomer([
                'full_name' => Yii::$app->user->identity->userDetail->getFullName(),
                'phone' => Yii::$app->user->identity->userDetail->phone,
                'email' => Yii::$app->user->identity->email,
            ]);
            $isValidateOrderCustomer = true;
        }

        $modelOrderTourists = [];
        for($i = 0; $i < Yii::$app->basket->getTouristCount(); $i++) {
            $modelOrderTourists[] = new OrderTourist();
        }

        $orderNotes = Yii::$app->request->post('OrderNote', []);

        $model->load(Yii::$app->request->post());

        if (
            Model::loadMultiple($modelOrderTourists, Yii::$app->request->post())
            && Model::validateMultiple($modelOrderTourists)
            && $model->load(Yii::$app->request->post())
            && $model->validate()
            && $isValidateOrderCustomer
            && $model->loadModelFromBasketAndSave($modelOrderCustomer)
        ) {
            $isSave = true;
            foreach ($modelOrderTourists as $key => $item) {
                if ($item->not_document > 0) {
                    $item->type_of_document = 0;
                    $item->passport_series = '';
                    $item->passport_number = '';
                    $item->passport_date_issue = null;
                    $item->passportFile = '';
                    $item->passport_scan = '';
                } else {
                    $item->passportFile = UploadedFile::getInstance($item, "[$key]passportFile");
                    $item->uploadPassport($model);
                }
                $item->order_id = $model->id;
                $isSave = $item->save(false) && $isSave;
            }

            foreach ($orderNotes as $key => $item) {
                $modelOrderNote = new OrderNote();
                $modelOrderNote->note = $item['note'];
                $modelOrderNote->order_id = $model->id;
                $isSave = $modelOrderNote->save(false) && $isSave;
            }

            $modelOrderCustomer->order_id = $model->id;
            $isSave = $modelOrderCustomer->validate() && $modelOrderCustomer->save() && $isSave;

            $model->createOrderInvoice();

            if ($isSave) {
                $this->sendTelegramNotification($model);

                if (!Yii::$app->user->isGuest) {
                    $countPeople = current($model->orderItems)->model->number_of_adults
                        + current($model->orderItems)->model->number_of_children;

                    $tour = Tour::findOne(current($model->orderItems)->model->tours['id']);
                    $tour->number_of_seats -= $countPeople;
                    if ($tour->number_of_seats < 1) {
                        $tour->status = Tour::STATUS_DISABLED;
                    }
                    $tour->save(false);
                    return $this->redirect(['user/requests']);
                }

                Yii::$app->session->addFlash('success', [
                    'title' => Yii::t('app', 'Ваш заказ почти оформлен'),
                    'body' => Yii::t('app', 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.')
                ]);
                return $this->goHome();
            }
        }

        return $this->render('index', [
            'basket' => $basket,
            'model' => $model,
            'modelOrderTourists' => $modelOrderTourists,
            'modelOrderCustomer' => $modelOrderCustomer,
            'modelOrderNote' => $modelOrderNote,
            'loginForm' => $loginForm,
            'modelAdditional' => AdditionalService::find()->allTour(),
        ]);
    }

    /**
     * @throws \yii\httpclient\Exception
     * @throws InvalidConfigException
     */
    private function sendTelegramNotification(Order $model): void
    {
        $telegramId = $model->user->telegram_id ?? false;
        $orderTitle = $model->tourCore->title ?? false;
        $orderExpired = OrderHelper::getTimeExpired($model);
        $orderExpired = TextHelper::formatWordByCount(
            $orderExpired,
            Yii::t('app', 'час'),
            Yii::t('app', 'часа'),
            Yii::t('app', 'часов')
        );

        if (!$telegramId || !$orderTitle) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();

        $telegramNotificationService->sendMessage([
            "type" => "telegram",
            "chatId" => $telegramId,
            "title" => "Ваш заказ $orderTitle успешно оформлен и ожидает оплату.",
            "description" => "Вы можете оплатить скачав счет на оплату или оплатить онлайн картой.\n\nОбратите внимание, ваш заказ будет ожидать полную оплату $orderExpired",
        ]);

        // Отправляем сообщение когда не все документы были добавлены
        $hasNotDocument = $model->getOrderTourist()
            ->andWhere(['not_document' => 1])
            ->exists();

        if ($hasNotDocument) {
            $telegramNotificationService->sendMessage([
                "type" => "telegram",
                "chatId" => $telegramId,
                "title" => "Обратите внимание, не все документы были предоставлены",
                "description" => "Ожидаем документы в ближайшее время",
            ]);
        }

        // Отправка менеджерам
        $telegramNotificationService->sendMessageToManagers([
            "title" => "Оформлен новый заказ",
            "description" => "Новый заказ $orderTitle был успешно оформлен",
        ]);
    }

    public function actionRemoveTourist()
    {
        if(!Yii::$app->request->isAjax) {
            throw new Exception('Ошибка удаления туриста');
        }

        if (Yii::$app->user->isGuest) {
            $count = (int)Yii::$app->session->get('basketTourist');
            Yii::$app->session->set('basketTourist', $count - 1);
            $response = true;
        } else {
            $basketTourist = BasketTourist::find()->where(['user_id' => Yii::$app->user->id])->one();
            $response = 0;
            if ($basketTourist) {
                $basketTourist->count -= 1;
                $response = $basketTourist->save();
            }
        }

        Yii::$app->response->format = Response::FORMAT_JSON;
        return ['status' => $response];
    }

    public function actionAdd()
    {
        $basket = new Basket([
            'class' => Yii::$app->request->post('class'),
            'data_source' => Yii::$app->request->post('data'),
        ]);

        try {
            Yii::$app->basket->add($basket);
        } catch (Exception $e) {
            Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => 'Не удалось добавить в корзину.']);
            if (getenv('APP_ENV') != 'prod') {
                Yii::$app->session->addFlash('error', ['title' => 'Ошибка', 'body' => $e->getMessage()]);
            }
        }

        return $this->redirect(['basket/index']);
    }

    public function actionDelete($id)
    {
        Yii::$app->basket->delete($id);
        return $this->redirect(['basket/index']);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @return yii\web\Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmail($token)
    {
        /* @var $model Order */
        $model = Order::find()->where(['verification_token' => $token])->one();
        if (!$model) {
            throw new BadRequestHttpException('Токен неверный.');
        }
        $model->status = Order::STATUS_WAIT_MODERATOR;
        $model->verification_token = null;
        if ($model->save(false)) {
            $model->sendNewBookingEmail();
            Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Почта успешно подтверждена, с вами свяжется наш менеджер.']);
            return $this->redirect(['basket/view', 'token' => $model->token]);
        } else {
            Yii::$app->session->setFlash('error', ['title' => 'Ошибка', 'body' => 'Произошла неизвестная ошибка, попробуйте позже.']);
            return $this->goHome();
        }
    }

    public function actionView($token)
    {
        $model = Order::find()->where(['token' => $token])->one();
        if (!$model) {
            throw new NotFoundHttpException('Страница не найдена.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionUploadTouristFile()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = new \frontend\models\form\BasketUploadTouristDocForm();
        $model->file = UploadedFile::getInstanceByName('file');

        $path = Yii::$app->params['frontSite'] . '/' . $model->upload();

        $checkDoc = $this->checkUploadTouristFile($path);

        if ($checkDoc) {
            return [
                'success' => true,
                'message' => 'Файл успешно загружен',
                'path' => $path
            ];
        }

        return [
            'success' => false,
            'message' => 'Ошибка',
            'errors' => $model->getErrors(),
        ];
    }

    private function checkUploadTouristFile($path): bool
    {
        $url = getenv('URI_SERVICE_CHECK_TOURIST_DOC');

        if (!$url) {
            throw new \Exception('Не задан URI_SERVICE_CHECK_TOURIST_DOC');
        }

        $data = [
            'documentImg' => $path
        ];

        $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer dasdreghtraVHYRfghedfew23r123edcsfdsfhfFDSDFfsdgew'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);

        // Игнорируем проверку SSL (для локальной разработки)
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $response = curl_exec($ch);

        $response = json_decode($response, true);

        if (curl_errno($ch)) {
            $response['faceDetected'] = false;
        }

        curl_close($ch);

        return !empty($response['faceDetected']) && $response['faceDetected'] == 'true';
    }
}