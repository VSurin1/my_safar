<?php
namespace common\components;


use yii\base\Component;

class Sletat extends Component
{
    /**
     * @var string
     */
    public $login;
    /**
     * @var string
     */
    public $password;

    /**
     * @var \sletatru\XmlGate
     */
    public $xmlGate;

    /**
     * @var \sletatru\JsonGate
     */
    public $jsonGate;

    public function init()
    {
        parent::init();

        $this->xmlGate = new \sletatru\XmlGate([
            'login' => $this->login,
            'password' => $this->password,
        ]);

        $this->jsonGate = new \sletatru\JsonGate([
            'login' => $this->login,
            'password' => $this->password,
        ]);
    }
}