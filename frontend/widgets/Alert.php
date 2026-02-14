<?php

namespace frontend\widgets;

use Yii;

/**
 * Alert widget renders a message from session flash. All flash messages are displayed
 * in the sequence they were assigned using setFlash. You can set message as following:
 *
 * ```php
 * Yii::$app->session->setFlash('error', 'This is the message');
 * Yii::$app->session->setFlash('success', 'This is the message');
 * Yii::$app->session->setFlash('info', 'This is the message');
 * ```
 *
 * Multiple messages could be set as follows:
 *
 * ```php
 * Yii::$app->session->setFlash('error', ['Error 1', 'Error 2']);
 * ```
 *
 * @author Kartik Visweswaran <kartikv2@gmail.com>
 * @author Alexander Makarov <sam@rmcreative.ru>
 */
class Alert extends \yii\bootstrap4\Widget
{
    /**
     * @var array the alert types configuration for the flash messages.
     * This array is setup as $key => $value, where:
     * - key: the name of the session flash variable
     * - value: the bootstrap alert type (i.e. danger, success, info, warning)
     */
    public $alertTypes = [
        'error' => 'alert-danger',
        'danger' => 'alert-danger',
        'success' => 'alert-success',
        'success-user-to-pay-order' => 'success-user-cabinet.php',
        'info' => 'alert-info',
        'warning' => 'alert-warning'
    ];
    /**
     * @var array the options for rendering the close button tag.
     * Array will be passed to [[\yii\bootstrap\Alert::closeButton]].
     */
    public $closeButton = [];


    /**
     * {@inheritdoc}
     */
    public function run()
    {
        $session = Yii::$app->session;
        $flashes = $session->getAllFlashes();
        $appendClass = isset($this->options['class']) ? ' ' . $this->options['class'] : '';

        foreach ($flashes as $type => $flash) {
            if (!isset($this->alertTypes[$type])) {
                continue;
            }

            if (!empty($flash[0])) {
                foreach ((array)$flash as $i => $message) {
                    $this->setMessage($type, $message, $appendClass, $i);
                }
            } else {
                $this->setMessage($type, $flash, $appendClass);
            }

            $session->removeFlash($type);
        }
    }

    private function setMessage($type, $message, $appendClass, $i = 0)
    {
        if (in_array($type, ['success', 'success-user-to-pay-order'])) {
            echo $this->render('@frontend/widgets/alert/views/success', [
                'title' => !empty($message['title']) ? $message['title'] : '',
                'body' => !empty($message['body']) ? $message['body'] : $message,
                'closeButton' => $this->closeButton,
                'options' => array_merge($this->options, [
                    'id' => $this->getId() . '-' . $type,
                    'class' => $this->alertTypes[$type] . $appendClass,
                ]),
            ]);
        } elseif ($type == 'error') {
            echo $this->render('@frontend/widgets/alert/views/error', [
                'title' => !empty($message['title']) ? $message['title'] : '',
                'body' => !empty($message['body']) ? $message['body'] : $message,
                'closeButton' => $this->closeButton,
                'options' => array_merge($this->options, [
                    'id' => $this->getId() . '-' . $type,
                    'class' => $this->alertTypes[$type] . $appendClass,
                ]),
            ]);
        } elseif ($type == 'warning') {
            echo $this->render('@frontend/widgets/alert/views/warning', [
                'title' => !empty($message['title']) ? $message['title'] : '',
                'body' => !empty($message['body']) ? $message['body'] : $message,
                'closeButton' => $this->closeButton,
                'options' => array_merge($this->options, [
                    'id' => $this->getId() . '-' . $type,
                    'class' => $this->alertTypes[$type] . $appendClass,
                ]),
            ]);
        } else {
            echo \yii\bootstrap4\Alert::widget([
                'body' => $message,
                'closeButton' => $this->closeButton,
                'options' => array_merge($this->options, [
                    'id' => $this->getId() . '-' . $type . '-' . $i,
                    'class' => $this->alertTypes[$type] . $appendClass,
                ]),
            ]);
        }
    }
}
