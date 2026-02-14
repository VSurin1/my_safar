<?php
namespace backend\controllers\hotel;

use yii\web\Controller;

class HotelController extends Controller
{
    public function actionIndex()
    {
        var_dump('test');
        return $this->render('index');
    }

    public function actionCreate()
    {
        var_dump('test');
        return $this->render('create');
    }
}