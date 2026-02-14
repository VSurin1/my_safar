<?php

namespace managers\frontend\widgets;

use common\models\TourCore;
use managers\frontend\models\PaUserTransaction;
use partners\frontend\models\User;
use Yii;
use yii\base\Widget;

class CountNewItemWidget extends Widget
{
    const TYPE_NEW_TOUR_PARTNERS = 2;
    const TYPE_NEW_TRANSACTION_PARTNERS = 3;
    const TYPE_NEW_REQUEST_OF_PARTNER = 4;

    public $type;
    private $count;

    public function run()
    {
        if ($this->type == self::TYPE_NEW_TOUR_PARTNERS) {
            $this->getCountTourPartners(TourCore::STATUS_WAIT_ACCEPT);
        }

        if ($this->type == self::TYPE_NEW_TRANSACTION_PARTNERS) {
            $this->getCountTransactionPartners();
        }

        if ($this->type == self::TYPE_NEW_REQUEST_OF_PARTNER) {
            $this->getCountRequestOfPartner();
        }

        return $this->count
            ?
                '
                    <span style="position: relative;">
                        <span 
                            class="alert-count" 
                            style=" position: absolute; top: 0px; right: -25px; left:auto; width: 17px; height: 18px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-size: 12px; font-weight: 500; color: #fff; background: #f62718; "
                        >' . $this->count . '</span>
                    </span>
                '
            :
                '';
    }

    private function getCountTourPartners($status = false)
    {
        $query = TourCore::find()->where(['not', ['partner_id' => null]]);
        if (Yii::$app->user->identity->isManager()) {
            $query->andfilterWhere(['partner_id' => Yii::$app->user->identity->getManagerPartners()]);
        }

        if ($status) {
            $query->andfilterWhere(['status' => $status]);
        }

        $this->count = $query->count();
    }

    private function getCountTransactionPartners()
    {
        $query = PaUserTransaction::find()->where([
            'type' => PaUserTransaction::TYPE_WITHDRAW,
            'status' => [
                PaUserTransaction::STATUS_WAITING_CONFIRM,
                PaUserTransaction::STATUS_CONFIRM,
            ]
        ]);

        $this->count = $query->count();
    }

    private function getCountRequestOfPartner()
    {
        $this->count = User::find()->where(['status' => User::STATUS_WAITING_PARTNER_REQUEST])->count();
    }
}