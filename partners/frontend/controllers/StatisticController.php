<?php

namespace partners\frontend\controllers;

use common\models\partners\PaUserTransaction;
use common\models\TourCore;
use frontend\models\PartnerTeamMember;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Настройки
 */
class StatisticController extends Controller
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
                ],
            ],
        ];
    }

    /**
     * @throws NotFoundHttpException
     */
    public function actionIndex($filterMemberId = false): string
    {
        $this->view->title = 'Статистика';
        $modelPartnerTeamMember = new PartnerTeamMember;
        if ($filterMemberId) {
            $modelPartnerTeamMember->filterMember = $filterMemberId;
        }

        return $this->render('index', [
            'model' => $this->findModel($filterMemberId),
            'countTourWaitFix' => $this->getCountTour(TourCore::STATUS_ADMIN_REJECT),
            'countTourPublic' => $this->getCountTour(TourCore::STATUS_PUBLISHED),
            'countTourCurrentMonthPublic' => $this->getCountTour(TourCore::STATUS_PUBLISHED, true),
            'countTourWaitAccept' => $this->getCountTour(TourCore::STATUS_WAIT_ACCEPT),
            'modelPartnerTeamMember' => $modelPartnerTeamMember,
            'filterMemberId' => $filterMemberId
        ]);
    }

    protected function getCountTour(int $status, bool $currentMont = false)
    {
        $request = TourCore::find()
            ->where([
                'partner_id' => \Yii::$app->user->id,
                'status' => $status
            ]);

        if ($currentMont) {
            $request->andWhere(["FROM_UNIXTIME(created_at,  '%Y%m')" => date('Ym')]);
        }

        return $request->count();
    }

    /**
     * Finds the PaUserTransaction model based on its primary key value.
     * @return PaUserTransaction the loaded model
     */
    protected function findModel($memberId = false): PaUserTransaction
    {
        $partnerId = $memberId ?? \Yii::$app->user->identity->id;
        if (($model = PaUserTransaction::findOne(['partner_id' => $partnerId])) !== null) {
            return $model;
        }

        return new PaUserTransaction(['partner_id' => $partnerId]);
    }
}