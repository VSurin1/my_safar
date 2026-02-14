<?php

namespace frontend\controllers;

use common\models\avia\AviaLuggage;
use common\models\avia\AviaTicket;
use common\models\avia\AviaTicketOrder;
use common\models\avia\AviaTicketOrderTourist;
use common\models\avia\search\AviaTicketForUserSearch;
use common\models\avia\AviaTicketOrderNotes;
use common\models\service\AdditionalService;
use common\models\voucher\VoucherLogo;
use frontend\models\form\SignupUserForm;
use frontend\models\User;
use frontend\models\UserDetail;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class AviaController extends Controller
{
    private $verification_token;
    private $token;

    /**
     * Страница поиска авиабилетов
     *
     * @return string|array
     */
    public function actionSearch()
    {
        $this->layout = 'template_first/main';

        $modelAviaTicketSearch = new AviaTicketForUserSearch();

        $aviaTicketDataProviderBig = $modelAviaTicketSearch->searchTo(Yii::$app->request->queryParams, 'big');
        $aviaTicketDataProviderTo = $modelAviaTicketSearch->searchTo(Yii::$app->request->queryParams);
        $aviaTicketDataProviderBack = $modelAviaTicketSearch->searchBack(Yii::$app->request->queryParams);

        $data = [
            'modelAviaTicketSearch' => $modelAviaTicketSearch,
            'aviaTicketDataProviderTo' => $aviaTicketDataProviderTo,
            'aviaTicketDataProviderBack' => $aviaTicketDataProviderBack,
            'aviaTicketDataProviderBig' => $aviaTicketDataProviderBig,
        ];

        if (Yii::$app->request->isAjax) {
            return [
                'view' => $this->ajaxSearch($data),
            ];
        }

        return $this->render('search', $data);
    }

    /**
     * Оформление заказа на авиабилет
     *
     * @param $aviaTicketId
     * @param $aviaTicketBackId
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException
     */
    public function actionCheckout($aviaTicketId, $aviaTicketBackId = false)
    {
        $this->layout = 'template_first/main';
        $get = Yii::$app->request->get();

        $modelAviaTicketOrder = new AviaTicketOrder();
        $modelAviaTicketOrderBack = new AviaTicketOrder();
        $modelUserDetail = new UserDetail();
        $modelUser = new User();

        $aviaOrderNotes = Yii::$app->request->post('AviaTicketOrderNotes', []);

        $aviaTicketTo = $this->findModel($aviaTicketId);
        $this->setCountAviaTicketPerson($aviaTicketTo, $get);
        $aviaTicketBack = false;
        if ($aviaTicketBackId) {
            $aviaTicketBack = $this->findModel($aviaTicketBackId);
            $this->setCountAviaTicketPerson($aviaTicketBack, $get);
        }

        $countTourists = $get['aviaOrderCountAdults'] + $get['aviaOrderCountChildrens'] + $get['aviaOrderCountBabys'];
        $modelAviaTicketOrderTourists = [];
        for ($i = 0; $i < $countTourists; $i++) {
            $modelAviaTicketOrderTourists[] = new AviaTicketOrderTourist();
        }

        $modelVoucherLogo = VoucherLogo::findOne(1);

        if (Yii::$app->request->isPost) {
            $user_id = Yii::$app->user->identity->id ?? '';

            if (Yii::$app->user->isGuest) {
                $email = Yii::$app->request->post('User')['email'] ?? null;

                if ($email && $user = User::findByEmail($email)) {
                    Yii::$app->user->login($user);
                    $user_id = Yii::$app->user->identity->id ?? null;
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
                    $user_id = $modelSignupUserForm->setSubjectMessage('Ваш заказ почти оформлен')
                        ->setEmailAttribute(['modelAviaTicketOrder' => $modelAviaTicketOrder, 'modelAviaTicketOrderBack' => $modelAviaTicketOrderBack])
                        ->setHtmlTemplate('emailAviaOrderGuest-html')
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
                                ['html' => 'emailManagerAviaOrder-html'],
                                ['user' => Yii::$app->user->identity, 'logo' => $modelVoucherLogo]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo($item->email)
                            ->setSubject('Новый заказ авиабилета')
                            ->send();

                        if (!$resultSentMessage) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }
            }

            $modelAviaTicketOrder->load(Yii::$app->request->post());
            $modelAviaTicketOrder->avia_ticket_id = $aviaTicketTo->id;
            $modelAviaTicketOrder->quantity_adults = Yii::$app->request->get('aviaOrderCountAdults');
            $modelAviaTicketOrder->quantity_children = Yii::$app->request->get('aviaOrderCountChildrens');
            $modelAviaTicketOrder->quantity_infants = Yii::$app->request->get('aviaOrderCountBabys');
            $modelAviaTicketOrder->user_id = $user_id;
            $isSave = $modelAviaTicketOrder->save();

            if ($aviaTicketBack) {
                $modelAviaTicketOrder->avia_ticket_back_id = $aviaTicketBack->id;
                $isSave = $modelAviaTicketOrder->save();
            }

            foreach ($aviaOrderNotes as $item) {
                $modelAviaOrderNote = new AviaTicketOrderNotes();
                $modelAviaOrderNote->note = $item['note'];
                $modelAviaOrderNote->avia_ticket_order_id = $modelAviaTicketOrder->id;
                $isSave = $modelAviaOrderNote->save(false) && $isSave;
            }

            if ($isSave) {
                AviaTicketOrder::loadMultiple($modelAviaTicketOrderTourists, Yii::$app->request->post());

                foreach ($modelAviaTicketOrderTourists as $key => &$modelAviaTicketOrderTourist) {
                    $modelAviaTicketOrderTourist->avia_ticket_order_id = $modelAviaTicketOrder->id;
                    $modelAviaTicketOrderTourist->photo = '-';
                    $modelAviaTicketOrderTourist->uploadPassport($key);
                    $modelAviaTicketOrderTourist->save();
                }

                $modelAdditionalService = new AdditionalService();
                $modelAdditionalService->createOrder($modelAviaTicketOrder->id, 'avia');

                if (Yii::$app->user->isGuest) {
                    $user = User::findOne($modelAviaTicketOrder->user_id);
                    $modelAviaTicketOrder->user_id = $modelSignupUserForm->sendEmail($user);

                    Yii::$app->session->addFlash('success', [
                        'title' => Yii::t('app', 'Ваш заказ почти оформлен'),
                        'body' => Yii::t('app', 'На Вашу почту был отправлен E-Mail с подтверждением Вашего профиля. <br> Пожалуйста подтвердите, после чего Ваш заказ будет доступен в личном кабинете.')
                    ]);
                    return $this->goHome();
                } else {
                    try {
                        $result = Yii::$app
                            ->mailer
                            ->compose(
                                ['html' => 'emailAviaOrderPay-html'],
                                [
                                    'user' => Yii::$app->user->identity,
                                    'modelAviaOrder' => $modelAviaTicketOrder,
                                    'modelAviaOrderBack' => $modelAviaTicketOrderBack,
                                    'logo' => $modelVoucherLogo
                                ]
                            )
                            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                            ->setTo(Yii::$app->user->identity->email)
                            ->setSubject('Заказ авиабилета')
                            ->send();

                        if (!$result) {
                            Yii::error('Failed to send email');
                        }
                    } catch (\Exception $e) {
                        Yii::error('Error sending email');
                    }
                }

                return $this->redirect('/user/avia');
            }
        }

        $priceWithSale = $aviaTicketTo->priceWithSale;
        $price = $aviaTicketTo->price;
        if ($aviaTicketBack) {
            $priceWithSale = $aviaTicketTo->priceWithSale + $aviaTicketBack->priceWithSale;
            $price = $aviaTicketTo->price + $aviaTicketBack->price;
        }

        return $this->render('checkout', [
            'modelAviaTicketOrder' => $modelAviaTicketOrder,
            'modelAdditional' => AdditionalService::find()->allAviaTicket(),
            'aviaTicketTo' => $aviaTicketTo,
            'aviaTicketBack' => $aviaTicketBack,
            'modelAviaTicketOrderTourists' => $modelAviaTicketOrderTourists,
            'modelUser' => $modelUser,
            'modelUserDetail' => $modelUserDetail,
            'price' => $price,
            'priceWithSale' => $priceWithSale,
            'agentPrice' => $aviaTicketTo->getAgentPrice($aviaTicketBack),
        ]);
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

    /**
     * Finds the AviaTicket model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return AviaTicket the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id): AviaTicket
    {
        if (($model = AviaTicket::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    /**
     * Устанавливаем количество туристов для расчета цены в билете
     *
     * @param AviaTicket $aviaTicket
     * @param array $get
     * @return void
     */
    private function setCountAviaTicketPerson(AviaTicket $aviaTicket, array $get)
    {
        $aviaTicket->setCountTourists([
            AviaTicket::ADULT => (int)$get['aviaOrderCountAdults'],
            AviaTicket::CHILD => (int)$get['aviaOrderCountChildrens'],
            AviaTicket::BABY => (int)$get['aviaOrderCountBabys'],
        ]);
    }

    private function ajaxSearch(array $data): string
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $aviaOrderCountAdults = Yii::$app->request->get('SearchAviaForm')['number_of_adults'];
        $aviaOrderCountChildren = Yii::$app->request->get('SearchAviaForm')['number_of_children'];
        $aviaOrderCountBabies = Yii::$app->request->get('SearchAviaForm')['number_of_baby'];

        $aviaTicketDataProviderTo = $data['aviaTicketDataProviderTo'];
        $aviaTicketDataProviderBack = $data['aviaTicketDataProviderBack'];
        $modelAviaTicketSearch = $data['modelAviaTicketSearch'];

        $result = '';
        foreach ($aviaTicketDataProviderTo->getModels() as $aviaTicket) {
            $aviaTicket->setCountTourists([
                AviaTicket::ADULT => $aviaOrderCountAdults,
                AviaTicket::CHILD => $aviaOrderCountChildren,
                AviaTicket::BABY => $aviaOrderCountBabies,
            ]);

            if ($modelAviaTicketSearch->date_back) {
                $aviaTicketsBack = $aviaTicketDataProviderBack->getModels();
                foreach ($aviaTicketsBack as $aviaTicketBack) {
                    $aviaTicketBack->setCountTourists([
                        AviaTicket::ADULT => $aviaOrderCountAdults,
                        AviaTicket::CHILD => $aviaOrderCountChildren,
                        AviaTicket::BABY => $aviaOrderCountBabies,
                    ]);

                    $result .= $this->renderAjax('avia-search/_item', [
                        'aviaTicket' => $aviaTicket,
                        'aviaTicketBack' => $aviaTicketBack,
                        'modelAviaTicketSearch' => $modelAviaTicketSearch,
                        'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                        'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                        'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                        'aviaOrderCountAdults' => $aviaOrderCountAdults,
                        'aviaOrderCountChildrens' => $aviaOrderCountChildren,
                        'aviaOrderCountBabys' => $aviaOrderCountBabies,
                    ]);
                }
            } else {
                $result .= $this->renderAjax('avia-search/_item', [
                    'aviaTicket' => $aviaTicket,
                    'aviaTicketBack' => false,
                    'modelAviaTicketSearch' => $modelAviaTicketSearch,
                    'aviaLuggageLuggage' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_LUGGAGE),
                    'aviaLuggageHand' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_HAND),
                    'aviaLuggageOversize' => $aviaTicket->getAviaLuggageByType(AviaLuggage::TYPE_OVERSIZE),
                    'aviaOrderCountAdults' => $aviaOrderCountAdults,
                    'aviaOrderCountChildrens' => $aviaOrderCountChildren,
                    'aviaOrderCountBabys' => $aviaOrderCountBabies,
                ]);
            }
        }

        return $aviaTicketDataProviderTo->getCount()
            ? $result
            : $this->renderAjax('_avia_404');
    }
}