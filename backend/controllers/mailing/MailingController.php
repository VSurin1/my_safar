<?php

namespace backend\controllers\mailing;

use common\models\mailing\Mailing;
use backend\models\search\mailing\MailingSearch;
use common\models\User;
use common\models\voucher\VoucherLogo;
use yii\web\UploadedFile;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use common\models\RBAC;
use yii\filters\AccessControl;

class MailingController extends Controller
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
                        'roles' => [RBAC::PERMISSION_BACKEND_NEWSLETTERS]
                    ],
                ],
                'denyCallback' => function () {
                    $this->goHome();
                }
            ],
        ];
    }

    public function actionIndex($categoryId = 1)
    {
        $mailingSearchModel = new MailingSearch();
        $mailingDataProvider = $mailingSearchModel->search($categoryId, Yii::$app->request->queryParams);
        $countPage = ceil($mailingDataProvider->totalCount / $mailingDataProvider->pagination->pageSize);
        $currentPage = 1;
        if (Yii::$app->request->get('page')) {
            $currentPage = Yii::$app->request->get('page');
        }

        return $this->render('index', compact(
            'mailingSearchModel',
            'mailingDataProvider',
            'countPage',
            'currentPage',
            'categoryId'
        ));
    }

    public function actionSendMessages()
    {
        $mailingModel = new Mailing();
        if ($mailingModel->load(Yii::$app->request->post())) {
            $categoryId = ((int)Yii::$app->request->post('category') === Mailing::CATEGORY_TRASH)
                ? Mailing::CATEGORY_TRASH
                : Mailing::CATEGORY_SENT;

            $mailingModel->category = $categoryId;

            $mailingModel->imageFile = UploadedFile::getInstance($mailingModel, 'imageFile');

            if ($mailingModel->upload() && $mailingModel->save() && $this->submitMessages($mailingModel)) {
                Yii::$app->session->setFlash('success', ['title' => 'Успех', 'body' => 'Сообщение было отправлено']);
                return $this->redirect(['mailing/index', 'categoryId' => $categoryId]);
            }
        }

        return $this->render('send-message', compact('mailingModel'));
    }

    public function actionDelete()
    {
        if ((int)Yii::$app->request->post('category') === Mailing::CATEGORY_SENT) {
            foreach (Yii::$app->request->post('mailing') as $mailingId) {
                $mailingModel = Mailing::findOne($mailingId);
                $mailingModel->category = Mailing::CATEGORY_TRASH;
                $mailingModel->update();
            }

            return true;
        }

        return Mailing::deleteAll(['id' => Yii::$app->request->post('mailing')]);
    }

    private function submitMessages(Mailing $mailingModel)
    {
        $mails = [];
        if ((int)$mailingModel->recipient === Mailing::RECIPIENT_ALL) {
            $users = User::find()
                ->select(['email'])
                ->joinWith(['roles'], false)
                ->where(['status' => User::STATUS_ACTIVE])
                ->andFilterWhere(['OR',
                    ['=', '{{%auth_item}}.name', 'agent'],
                    ['=', '{{%auth_item}}.name', 'user'],
                ])
                ->all();
        } elseif ((int)$mailingModel->recipient === Mailing::RECIPIENT_AGENT) {
            $users = User::find()
                ->select(['email'])
                ->joinWith(['roles'], false)
                ->where(['status' => User::STATUS_ACTIVE])
                ->andFilterWhere(['=', '{{%auth_item}}.name', 'agent'])
                ->all();
        } elseif ((int)$mailingModel->recipient === Mailing::RECIPIENT_CUSTOMER) {
            $users = User::find()
                ->select(['email'])
                ->joinWith(['roles'], false)
                ->where(['status' => User::STATUS_ACTIVE])
                ->andFilterWhere(['=', '{{%auth_item}}.name', 'user'])
                ->all();
        }

        $users = ArrayHelper::getColumn($users, ['id' => 'email']);

        $modelVoucherLogo = VoucherLogo::findOne(1);

        $mailer = Yii::$app
            ->mailer
            ->compose(
                ['html' => 'mailing-users-html'],
                ['mailingModel' => $mailingModel, 'logo' => $modelVoucherLogo]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->params['senderName']])
            ->setTo($users)
            ->setSubject($mailingModel->title);

        if (!empty($mailingModel->file)) {
            $mailer->attachContent(file_get_contents($mailingModel->getPathToFile()), [
                'fileName' => $mailingModel->file,
            ]);
        }

        try {
            $result = $mailer->send();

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
}