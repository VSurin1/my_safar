<?php

namespace frontend\widgets\infoVisa;

use Yii;
use yii\base\BaseObject;
use yii\base\Widget;
use frontend\models\form\visa\VisaOrderForm;

class InfoVisa extends Widget
{
    public function run()
    {
        $visaOrderForm = new VisaOrderForm();
        if (!empty($visaOrderForm->visaView->visaViewInfoPopup)) {
            if ($visaOrderForm->load(Yii::$app->request->get())) {
                $visaPopup = $visaOrderForm->visaView->visaViewInfoPopup;
                $visaPopup = $visaPopup[0];
                return $this->render('info-visa', compact('visaPopup'));
            }
        }

        return false;
    }
}