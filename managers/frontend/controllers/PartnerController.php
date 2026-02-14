<?php

namespace managers\frontend\controllers;

use common\models\voucher\VoucherLogo;
use Yii;
use common\models\RBAC;
use managers\frontend\models\search\PartnerRequestRegisterSearch;
use managers\frontend\models\form\partner\SignupForm;
use partners\frontend\models\User;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Контроллер управления партнером
 */
class PartnerController extends Controller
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
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['requests'],
                        'roles' => ['?']
                    ],
                ],
            ],
        ];
    }

    /**
     * Регистрация партнера
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $this->layout = 'signup';
        $this->view->title = 'Регистрация партнера';

        if (
            empty(Yii::$app->user->identity)
            || (!empty(Yii::$app->user->identity) && !Yii::$app->user->identity->isTopManager())
        ) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->addFlash('success', 'Спасибо за регистрацию');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    public function actionRequests($token = '')
    {
        $this->view->title = 'Заявки для партнерства';

        $user = \managers\frontend\models\User::findOne(['auth_key' => $token]);

        if ($user && $token) {
            Yii::$app->user->login($user);
        } else {
            if (Yii::$app->user->isGuest) {
                throw new NotFoundHttpException('The requested page does not exist.');
            }
        }

        $searchModel = new PartnerRequestRegisterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('requests', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionRequestView($id)
    {
        $model = User::findOne($id);
        return $this->renderPartial('request-view', [
            'model' => $model,
            'pass' => Yii::$app->security->generateRandomString(6),
        ]);
    }

    public function actionRequestDelete($id)
    {
        $model = User::findOne($id);
        $model->status = $model::STATUS_DELETED;
        $model->save();

        return $this->redirect(['/partner/requests/']);
    }

    public function actionRequestRegister($id, $pass)
    {
        $model = User::findOne($id);
        $model->password_hash = Yii::$app->security->generatePasswordHash($pass);
        $model->status = $model::STATUS_ACTIVE;
        $model->save();

        $managerPartners = (new Query())
            ->from('user')
            ->select(['user.id user_id', 'COUNT(ma_manager_partner.partner_id) count'])
            ->leftJoin('auth_assignment', 'auth_assignment.user_id = user.id')
            ->leftJoin('ma_manager_partner', 'ma_manager_partner.manager_id = user.id')
            ->where(['auth_assignment.item_name' => RBAC::ROLE_MANAGER])
            ->groupBy('user.id')
            ->orderBy(['COUNT(ma_manager_partner.partner_id)' => SORT_ASC])
            ->all();

        $managerId = $managerPartners[0]['user_id'];
        foreach ($managerPartners as $managerPartner) {
            if ($managerPartner['count'] < 20) {
                $managerId = $managerPartner['user_id'];
                break;
            }
        }

        if (!empty($managerId)) {
            Yii::$app->db->createCommand()->insert('ma_manager_partner', [
                'manager_id' => $managerId,
                'partner_id' => $model->id,
            ])->execute();
        }

        $modelVoucherLogo = VoucherLogo::findOne(1);

        try {
            $resultSentMessage = Yii::$app
                ->mailer
                ->compose(
                    ['html' => 'partnerRegister-html'],
                    [
                        'user' => $model,
                        'pass' => $pass,
                        'link' => getenv('APP_PARTNER_FRONT_URL') . '/auth/login/',
                        'logo' => $modelVoucherLogo
                    ]
                )
                ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
                ->setTo($model->email)
                ->setSubject('Доступы к партнерской программе')
                ->send();

            if (!$resultSentMessage) {
                Yii::error('Failed to send email');
            }
        } catch (\Exception $e) {
            Yii::error('Error sending email');
        }

        die;
    }
}
