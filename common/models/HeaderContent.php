<?php

namespace common\models;

use yii\db\ActiveRecord;
use Yii;

class HeaderContent extends ActiveRecord
{
    public static function tableName()
    {
        return 'header_content';
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'header_logo' => 'Логотип в header',
            'mobile_header_logo' => 'Логотип в header на мобильных устройствах',
        ];
    }

    public function getHeaderLogo()
    {
        return $this->header_logo ? Yii::$app->params['frontSite']  . '/uploads/header/' . $this->id . '/' . $this->header_logo : null;
    }

    public function getMobileHeaderLogo()
    {
        return $this->mobile_header_logo ? Yii::$app->params['frontSite']  . '/uploads/header/' . $this->id . '/' . $this->mobile_header_logo : null;
    }
}