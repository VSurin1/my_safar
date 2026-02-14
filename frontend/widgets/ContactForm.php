<?php


namespace frontend\widgets;


use Yii;
use yii\base\Widget;

class ContactForm extends Widget
{
    public function run()
    {
        $contactModel = new \frontend\models\form\ContactForm();
        if ($contactModel->load(Yii::$app->request->post()) && $contactModel->validate()) {
            $contactModel->send();
            Yii::$app->session->addFlash('success', ['title' => 'Отправка сообщения', 'body' => 'Ваше сообщение отправленно.']);
            Yii::$app->response->refresh();
            Yii::$app->response->send();
            die;
        }
        return $this->render('contact-form', ['model' => $contactModel]);
    }
}