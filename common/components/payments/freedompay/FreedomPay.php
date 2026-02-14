<?php

namespace common\components\payments\freedompay;

use common\models\modules\ModuleSettings;
use Yii;
use yii\base\Component;
use yii\helpers\ArrayHelper;
use SimpleXMLElement;

class FreedomPay extends Component
{
    public $amount;
    public $orderId;
    public $userPhone;
    public $email;

    public $baseUrl;
    public $description;
    private $merchantId;
    private $secretWord;

    /**
     * @var array
     */
    private $arrReq;

    /**
     * @var array
     */
    private $options = [
        'name' => 'Оплатить',
        'class' => 'btn btn-success btnPay',
    ];

    public function init()
    {
        parent::init();

        $this->initEnv();
        $this->initArrayReq();

        Yii::setAlias('@freedomPay', __DIR__);
    }

    /**
     * @param array $options
     * @return string
     */
    public function buttonPay(array $options = []): string
    {
        $options = ArrayHelper::merge($this->options, $options);
        
        return Yii::$app->view->render('@freedomPay/views/form', [
            'arrReq' => $this->arrReq,
            'action' => 'https://api.freedompay.kg/payment.php',
            'options' => $options,
        ]);
    }

    private function initEnv()
    {
        $keysForModuleOnlinePayment = ['merchant_id', 'secret_word'];

        $valuesForModuleOnlinePayment = ModuleSettings::getValuesByKeys(6, $keysForModuleOnlinePayment);
//        $this->merchantId = getenv('FP_MERCHANT_ID');
//        $this->secretWord = getenv('FP_SECRET_WORD');
        $this->merchantId = $valuesForModuleOnlinePayment['merchant_id'];
        $this->secretWord = $valuesForModuleOnlinePayment['secret_word'];
    }

    private function initArrayReq()
    {
        $checkUrl = $this->baseUrl . '/?action=check';
        $callback = $this->baseUrl . '/?action=callback';
        $successUrl = $this->baseUrl . '/?action=success';
        $failureUrl = $this->baseUrl . '/?action=failure';

        $strCurrency = 'kgs';
        $lifetime = 2;

        $keysForModuleOnlinePayment = ['environment'];

        $valuesForModuleOnlinePayment = ModuleSettings::getValuesByKeys(6, $keysForModuleOnlinePayment);

        //$isTestingMode = getenv('FP_TESTING_MODEL') ?? 1;
        $isTestingMode = $valuesForModuleOnlinePayment['environment'] ?? 1;

        $this->arrReq = array(
            'pg_amount'             => $this->amount,
            'pg_check_url'          => $checkUrl,
            'pg_description'        => $this->description,
            'pg_encoding'           => 'UTF-8',
            'pg_currency'           => $strCurrency,
            'pg_user_ip'            => $_SERVER['REMOTE_ADDR'],
            'pg_lifetime'           => !empty($lifetime) ? $lifetime * 3600 : 86400,
            'pg_merchant_id'        => $this->merchantId,
            'pg_order_id'           => $this->orderId,
            'pg_result_url'         => $callback,
            'pg_request_method'     => 'GET',
            'pg_salt'               => rand(21, 43433),
            'pg_success_url'        => $successUrl,
            'pg_failure_url'        => $failureUrl,
            'pg_user_phone'         => (int)preg_replace('/\D/', '', $this->userPhone),
            'pg_user_contact_email' => $this->email,
            'pg_testing_mode'       => $isTestingMode,
        );

        $this->arrReq['pg_sig'] = $this->make('payment.php', $this->arrReq, $this->secretWord);
    }

    public function make($scriptName, $arrReq, $secret_word)
    {
        $sign_data = $this->prepare_send($arrReq);
        ksort($sign_data);

        array_unshift($sign_data, $scriptName);
        array_push($sign_data, $secret_word);
        $sig = implode(';', $sign_data);

        return md5($sig);
    }

    public function prepare_send($data, $parent_name = '')
    {
        if (!is_array($data)) {
            return $data;
        }

        $arrFlatParams = [];
        $i = 0;

        foreach ($data as $key => $val) {
            $i++;
            $name = $parent_name . ((string)$key) . sprintf('%03d', $i);

            if (is_array($val)) {
                $arrFlatParams = array_merge($arrFlatParams, $this->prepare_send($val, $name));
                continue;
            }

            $arrFlatParams += array($name => (string)$val);
        }

        return $arrFlatParams;
    }

    /**
     * @param $className
     * @return false
     * @throws \Exception
     */
    public function hasOrder($className)
    {
        if (!empty(Yii::$app->request->post())) {
            $data = Yii::$app->request->post();
        } else {
            $data = Yii::$app->request->get();
        }

        $keysForModuleOnlinePayment = ['merchant_id', 'secret_word'];

        $valuesForModuleOnlinePayment = ModuleSettings::getValuesByKeys(6, $keysForModuleOnlinePayment);

        $freedomPay = new FreedomPay();

        //$secret_word = getenv('FP_SECRET_WORD');
        $secret_word = $valuesForModuleOnlinePayment['secret_word'];
        $model = $className::findOne($data['pg_order_id']);
        $arrResponse['pg_salt'] = $data['pg_salt'];

        if (!$model->id) {
            return false;
        }

        $arrResponse['pg_sig'] = $freedomPay->make(
            'index.php',
            $arrResponse,
            $secret_word
        );

//        $merchantId = getenv('FP_MERCHANT_ID');
//        $secretKey = getenv('FP_SECRET_WORD');

        $merchantId = $valuesForModuleOnlinePayment['merchant_id'];
        $secretKey = $valuesForModuleOnlinePayment['secret_word'];

        $request = [
            'pg_merchant_id'=> $merchantId,
            'pg_payment_id' => $data['pg_payment_id'],
            'pg_salt' => $data['pg_salt'],
        ];

        ksort($request);
        array_unshift($request, 'get_status2.php');
        array_push($request, $secretKey);

        $request['pg_sig'] = md5(implode(';', $request));

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.freedompay.kg/get_status2.php");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        $response = curl_exec($ch);
        curl_close($ch);

        $xmlObj = new SimpleXMLElement($response);
        if (trim($xmlObj->pg_transaction_status) !== 'ok') {
            return false;
        }

        return $model;
    }
}