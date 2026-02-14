<?php

namespace backend\controllers;

use yii\web\Controller;

class MessengerController extends Controller
{
    public function actionIndex($type)
    {
        if ($type == 1) {
            return $this->render('index_404', ['type' => $type]);
        } else if ($type == 2) {
            return $this->render('index', ['type' => $type]);
        } else if ($type == 3) {
            return $this->render('index_404', ['type' => $type]);
        } else if ($type == 4) {
            return $this->render('index', ['type' => $type]);
        } else if ($type == 5) {
            return $this->render('index', ['type' => $type]);
        } else if ($type == 6) {
            return $this->render('manager');
        }
    }
}