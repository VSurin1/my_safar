<?php

namespace frontend\widgets\popup;

use common\models\Contacts;
use yii\base\Widget;

class ContactsPopup extends Widget
{
    public function run()
    {
        $model = Contacts::find()->all();

        return $this->render('contacts-popup', compact('model'));
    }
}