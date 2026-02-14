<?php

namespace frontend\controllers;

use backend\models\search\ExcursionRequest;
use common\models\hotel\HotelOrder;
use common\models\transfer\TransferOrder;
use common\models\visa\VisaOrder;
use common\models\Order;
use common\models\avia\AviaTicketOrder;
use common\models\voucher\VoucherLogo;
use Yii;
use common\models\User;
use common\models\UserDetail;
use frontend\models\form\CreateSubAgentForm;
use yii\web\Controller;
use yii\db\Exception;
use yii\widgets\ActiveForm;
use yii\web\Response;
use common\models\agent\SubAgent;

/**
 * SubAgentsController implements the actions for SubAgent model.
 */
class SubAgentsController extends Controller
{
    public function actions()
    {
        $this->layout = 'sub-agents/main';
    }

    /**
     * Lists all UserTransaction models.
     * @return mixed
     */
    public function actionIndex()
    {
        $model = new CreateSubAgentForm();
        $modelsSubAgent = SubAgent::find()->where(['agent_id' => Yii::$app->user->identity->id])->all();

        return $this->render('index', [
            'model' => $model,
            'modelsSubAgent' => $modelsSubAgent
        ]);
    }

    public function actionCreate()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $model = new CreateSubAgentForm();
        $model->password = $model->randomPassword();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->addFlash('success', ['title' => 'Регистрация', 'body' => 'Субагент зарегистрирован']);
            return ['code' => 200];
        }

        return [
            'code' => 500,
            'modelUser' => ActiveForm::validate($model),
        ];
    }

    public function actionUpdate()
    {
        $request = Yii::$app->getRequest();
        $modelUser = User::findOne($request->post('User')['id']);
        $modelUserDetail = $modelUser->userDetail;
        $modelUserDetail->scenario = $modelUserDetail::SCENARIO_REGISTER_SUB_AGENT;
        $modelUserDetail->load($request->post());

        $password = Yii::$app->request->post('User')['password'] ?? '';
        if ($password) {
            $modelUser->setPassword($password);
        }

        if (
            $modelUser->load($request->post())
            && $modelUserDetail->load($request->post())
            && empty(ActiveForm::validate($modelUser))
            && empty(ActiveForm::validate($modelUserDetail))
            && $modelUser->save()
            && $modelUserDetail->save()
        ) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'code' => 200,
                'cardUserDetail' => $this->renderPartial('card_user_detail', ['modelUser' => $modelUser, 'key' => 0]),
                'cardUser' => $this->renderPartial('card-user', ['modelUser' => $modelUser, 'key' => 0]),
                'userId' => $modelUser->id,
            ];
        }

        return $this->renderAjax('_form_edit', [
            'modelUser' => $modelUser,
            'modelUserDetail' => $modelUser->userDetail,
        ]);
    }

    public function actionValidateCreateForm()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $request = Yii::$app->getRequest();
        $modelUser = new User();
        $modelUserDetail = new UserDetail();
        $modelUserDetail->scenario = $modelUserDetail::SCENARIO_REGISTER_SUB_AGENT;

        if (
            $request->isAjax
            && $modelUser->load($request->post(), 'CreateSubAgentForm')
            && $modelUserDetail->load($request->post(), 'CreateSubAgentForm')
            && empty(ActiveForm::validate($modelUser))
            && empty(ActiveForm::validate($modelUserDetail))
        ) {
            return ['code' => 200];
        }

        return ['code' => 500];
    }

    public function actionSaveUserForm()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $request = Yii::$app->getRequest();
        $modelUser = User::findOne($request->post('User')['id']);
        $modelUserDetail = $modelUser->userDetail;
        $modelUserDetail->scenario = $modelUserDetail::SCENARIO_REGISTER_SUB_AGENT;

        if (
            $request->isAjax
            && $modelUser->load($request->post())
            && $modelUserDetail->load($request->post())
            && empty(ActiveForm::validate($modelUser))
            && empty(ActiveForm::validate($modelUserDetail))
        ) {
            return ['code' => 200];
        }
        
        return [
            'code' => 500,
            'modelUser' => ActiveForm::validate($modelUser),
            'modelUserDetail' => ActiveForm::validate($modelUserDetail),
        ];
    }

    /**
     * Deletes an existing TourCore model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return void|\yii\web\Response
     * @throws \Throwable
     */
    public function actionDelete(int $id)
    {
        $modelUser = User::findOne($id);
        $modelUserDetail = UserDetail::findOne(['user_id' => $id]);
        
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $modelUser->delete();
            $modelUserDetail->delete();

            $transaction->commit();

            return $this->redirect(['sub-agents/index']);
        } catch (Exception $e) {
            $transaction->rollBack();

            Yii::error('Error while deleting: ' . $e->getMessage());
        }
    }

    public function actionSendMessage($userId)
    {
        $modelUser = User::findOne($userId);
        if ($modelUser->status !== User::STATUS_INACTIVE) {
            return false;
        }

        $password = (new CreateSubAgentForm())->randomPassword();
        $modelUser->setPassword($password);
        $modelUser->save();

        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $result = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'emailVerifySubAgent-html'],
                    ['user' => $modelUser, 'password' => $password, 'logo' => $modelVoucherLogo]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($modelUser->email)
                ->setSubject('Регистрация субагента')
                ->send();

            if (!$result) {
                Yii::error('Failed to send email');
                return false;
            }

            return true;
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        return false;
    }

    public function actionGetOrders()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $userId = Yii::$app->request->post('userId');
        $modelOrder = Order::find()->where(['user_id' => $userId])->all();
        $modelExcursionRequest = ExcursionRequest::find()->where(['user_id' => $userId])->all();
        $modelHotelOrder = HotelOrder::find()->where(['user_id' => $userId])->all();
        $modelTransferOrder = TransferOrder::find()->where(['user_id' => $userId])->all();
        $modelVisaOrder = VisaOrder::find()->where(['user_id' => $userId])->all();
        $modelAviaOrder = AviaTicketOrder::find()->where(['user_id' => $userId])->all();

        $result = [];

        /* @var Order $item */
        foreach ($modelOrder as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на тур'),
                'date' => $this->formatDate($item->created_at, true),
            ];
        }

        /* @var ExcursionRequest $item */
        foreach ($modelExcursionRequest as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на экскурсию'),
                'date' => $this->formatDate($item->date),
            ];
        }

        /* @var HotelOrder $item */
        foreach ($modelHotelOrder as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на отель'),
                'date' => $this->formatDate($item->date_from),
            ];
        }

        /* @var TransferOrder $item */
        foreach ($modelTransferOrder as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на трансфер'),
                'date' => $this->formatDate($item->date),
            ];
        }

        /* @var VisaOrder $item */
        foreach ($modelVisaOrder as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на визу'),
                'date' => $this->formatDate($item->date),
            ];
        }

        /* @var AviaTicketOrder $item */
        foreach ($modelAviaOrder as $item) {
            $result[] = [
                'title' => Yii::t('app', 'Заказ на авиабилет'),
                'date' => $this->formatDate($item->created_at),
            ];
        }

        return $this->renderPartial('_orders', ['orders' => $result]);
    }

    private function formatDate($date, $isUnix = false): string
    {
        $dayTranslations = array(
            'Monday' => Yii::t('app', 'Понедельник'),
            'Tuesday' => Yii::t('app', 'Вторник'),
            'Wednesday' => Yii::t('app', 'Среда'),
            'Thursday' => Yii::t('app', 'Четверг'),
            'Friday' => Yii::t('app', 'Пятница'),
            'Saturday' => Yii::t('app', 'Суббота'),
            'Sunday' => Yii::t('app', 'Воскресенье')
        );

        if ($isUnix === false) {
            $date = strtotime($date);
        }
        $formattedDate = date('l d, Y H:i', $date);
        return strtr($formattedDate, $dayTranslations);
    }
}
