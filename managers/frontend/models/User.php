<?php

namespace managers\frontend\models;

use Yii;

class User extends \common\models\User
{
    private $pathImg = 'uploads/users';

    public function getStatusText()
    {
        return $this->getStatuses()[$this->status];
    }

    public function getDaysSinceRegistration()
    {
        $currentDate = new \DateTime();
        $registrationDate = new \DateTime(date('Y-m-d H:i:s', $this->created_at));

        $interval = $currentDate->diff($registrationDate);
        return $interval->days;
    }

    /**
     * @return string
     */
    public function getFullPathImg()
    {
        return Yii::getAlias('@frontend') . '/web/' . $this->pathImg;
    }

    /**
     * @return string
     */
    public function getPathImg()
    {
        return Yii::$app->params['frontSite'] . '/' . $this->pathImg . '/' . $this->userDetail->img;
    }
}