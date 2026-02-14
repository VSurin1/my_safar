<?php

namespace backend\controllers\agent;

use backend\models\search\agent\OrderAgentReportSearch;
use common\components\SubscriptionCheckBehavior;
use common\models\Order;
use common\models\OrderAgentReport;
use common\models\RBAC;
use common\services\telegram\TelegramNotificationService;
use frontend\helpers\SitePartnerHelper;
use kartik\mpdf\Pdf;
use yii\base\InvalidConfigException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\httpclient\Exception;
use yii\web\Controller;
use Yii;
use yii\web\NotFoundHttpException;
use NumberToWords\NumberToWords;

class OrderAgentReportController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view-pdf', 'accept', 'export'],
                        'allow' => true,
                        'roles' => [RBAC::PERMISSION_BACKEND_USERS]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'accept' => ['POST'],
                    'view-pdf' => ['POST'],
                ],
            ],
            'subscriptionCheck' => [
                'class' => SubscriptionCheckBehavior::className(),
            ],
        ];
    }

    public function actionExport()
    {
        $searchModel = new OrderAgentReportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, false);

        $exportService = new \common\services\AgentReport\Export();
        $exportService->setReportDataProvider($dataProvider);

        return $exportService->actionExport();
    }

    public function actionIndex()
    {
        $searchModel = new OrderAgentReportSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionViewPdf($order_id): string
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_HTML;

        $body = Yii::$app->request->getRawBody();
        $data = json_decode($body, true);

        $model = Order::findOne($order_id);

        if ($model->orderAgentReport) {
            $orderAgentReport = $model->orderAgentReport;
            $orderAgentReport->order_id = $order_id;
            $orderAgentReport->load($data);
            $orderAgentReport->save();
        } else {
            $orderAgentReport = new OrderAgentReport();
            $orderAgentReport->order_id = $order_id;
            $orderAgentReport->load($data);
            $orderAgentReport->save();
        }

        $sum5 = $orderAgentReport->ticket + $orderAgentReport->visa + $orderAgentReport->insurance
            + $orderAgentReport->apartment + $orderAgentReport->transfer + $orderAgentReport->other;

        $title1 = 'Авиаперелеты: ' . current($model->orderItems)->model->modelTour->tourAirline[0]->cityFrom->title ?? null;
        $title1 = $title1 . ' - ' . current($model->orderItems)->model->modelTour->tourAirline[0]->cityTo->title ?? null;

        $hotels = $model->tourCore->tourHotels ?? [];
        $title3 = [];
        foreach ($hotels as $tourHotel) {
            $title3[] = $tourHotel->hotel->city->title ?? null;
        }
        if (!empty($title3)) {
            $title3 = implode('/ ', $title3);

            $title3 = "
                Проживание в городах $title3 на <br>
                условиях, согласно выбранному пакету клиента; <br>            
            ";
        } else {
            $title3 = '';
        }

        $transfers = current($model->orderItems)->model->modelTour->tourTransport ?? [];
        $title4 = [];
        foreach ($transfers as $transfer) {
            $title4[] = $transfer->bus ?? null;
        }

        if (!empty($title4)) {
            $title4 = implode(' / ', $title4);

            $title4 = "
                Трансфер: $title4; <br>
            ";
        } else {
            $title4 = '';
        }

        $title2 = $title3 . $title4 . 'Прочие условия';

        $totalPrice = $sum5 + $orderAgentReport->agency_reward;
        $totalPriceText = $this->numberToWords($totalPrice);

        $userFullName = $model->user->userDetail->full_name ?? '';
        $inn = $model->user->agentContact->inn ?? $model->user->inn ?? '';
        $bik = $model->user->bik ?? '';
        $bank = $model->user->bank ?? '';
        $checkingAccount = $model->user->checking_account ?? '';

        $data = [
            'sum_1' => $orderAgentReport->ticket,
            'sum_2' => $orderAgentReport->visa + $orderAgentReport->insurance,
            'sum_3' => $orderAgentReport->apartment + $orderAgentReport->transfer + $orderAgentReport->other,
            'sum_4' => $sum5,
            'sum_5' => $orderAgentReport->agency_reward,
            'sum_6' => $sum5 + $orderAgentReport->agency_reward,
            'tourist_count' => $model->getOrderTourist()->count(),
            'title_1' => $title1,
            'title_2' => $title2,
            'totalPriceText' => ucfirst($totalPriceText),
            'user_name' => $model->user->userDetail->getFullName() ?? '-',
            'userFullName' => $userFullName ?? '',
            'inn' => $inn ?? '',
            'bik' => $bik ?? '',
            'bank' => $bank ?? '',
            'checkingAccount' => $checkingAccount ?? '',
        ];

        $this->generate($model, $data);

        return $this->renderPartial('component/view_pdf_content', [
            'order_id' => $order_id,
        ]);
    }

    public function actionAccept($order_id): array
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $body = Yii::$app->request->getRawBody();
        $data = json_decode($body, true);

        $model = Order::findOne($order_id);

        if ($model->orderAgentReport) {
            $orderAgentReport = $model->orderAgentReport;
            $orderAgentReport->order_id = $order_id;
            $orderAgentReport->status = 'approve';

            if ($orderAgentReport->load($data) && $orderAgentReport->save()) {
                $this->addUserDoc($model);
                $this->sendTelegramNotification($model);

                return [
                    'status' => true,
                ];
            }
        } else {
            $orderAgentReport = new OrderAgentReport();
            $orderAgentReport->order_id = $order_id;
            $orderAgentReport->status = 'approve';

            if ($orderAgentReport->load($data) && $orderAgentReport->save()) {
                $this->addUserDoc($model);
                $this->sendTelegramNotification($model);

                return [
                    'status' => true,
                ];
            }
        }

        return [
            'status' => false,
            'mode' => $orderAgentReport->getErrors()
        ];
    }

    private function addUserDoc(Order $model): void
    {
        $source = Yii::getAlias('@backend/web/uploads/agent/reports/' . $model->id . '/report.pdf');
        $destination = Yii::getAlias('@frontend/web/uploads/agent/reports/' . $model->id);

        if (!is_dir($destination)) {
            mkdir($destination, 0777, true);
        }

        copy($source, $destination . '/report.pdf');
    }

    /**
     * @throws Exception
     * @throws InvalidConfigException
     */
    private function sendTelegramNotification(Order $model): void
    {
        $telegramId = $model->user->telegram_id ?? false;
        $orderTitle = $model->tourCore->title ?? false;

        if (!$telegramId || !$orderTitle) {
            return;
        }

        $telegramNotificationService = new TelegramNotificationService();

        $link = getenv('APP_FRONT_URL') . "/uploads/agent/reports/" . $model->id . "/report.pdf";
        $telegramNotificationService->sendMessage([
            "type" => "telegram",
            "chatId" => $telegramId,
            "title" => "Вам предоставлен подробный отчет по вашему заказу",
            "description" => "По заказу $orderTitle вам был выслан подробный отчет. Спасибо что вы с нами",
            "link" => $link,
            "textLink" => 'Просмотреть отчет',
        ]);
    }

    protected function findModel($id)
    {
        if (($model = OrderAgentReport::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function generate(Order $model, $data): string
    {
        $pathDir = Yii::getAlias('@backend/web/uploads/agent/reports/' . $model->id);
        if (!is_dir($pathDir)) {
            mkdir($pathDir, 0777, true);
        }

        $fileName = 'report.pdf';
        $pathFile = $pathDir . '/' . $fileName;

        $content = SitePartnerHelper::viewCommonRender(Yii::$app->view, 'services/invoice/views/report-agent-invoice-pdf', [
            'data' => $data,
        ]);

        $pdf = new Pdf([
            'mode' => Pdf::MODE_UTF8,
            'destination' => Pdf::DEST_FILE,
            'filename' => $pathFile,
            'format' => [360, 297],
            'orientation' => Pdf::ORIENT_LANDSCAPE,
            'marginTop' => 10,
            'marginBottom' => 20,
            'marginLeft' => 20,
            'marginRight' => 20,
            'content' => $content,
            'cssFile' => '@frontend/web/css/invoice/pdf-invoice-style.css',
        ]);

        $pdf->render();

        return $fileName;
    }

    private function numberToWords(?float $totalPrice): string
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('ru');
        return $numberTransformer->toWords($totalPrice);
    }
}