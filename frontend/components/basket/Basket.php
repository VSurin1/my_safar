<?php

namespace frontend\components\Basket;


use Yii;
use yii\web\Cookie;
use yii\base\Exception;
use yii\bootstrap4\Html;
use yii\base\BaseObject;
use yii\helpers\ArrayHelper;
use yii\base\InvalidConfigException;
use frontend\models\BasketTourist;

/**
 *
 * @property void $fromAny
 * @property array $fromDB
 * @property array $fromSession
 * @property mixed $cookie
 * @property array $fromCookie
 * @property mixed $session
 */
class Basket extends BaseObject
{
    /**
     * @var int 6 month by default
     */
    public $cookieExpire = 60 * 60 * 24 * 180;
    /**
     * @var string
     */
    public $cookieName = 'basket';
    /**
     * @var string
     */
    public $sessionName = 'basket';

    private $cache = null;

    public function init()
    {
        parent::init();
        $user = Yii::$app->user;
        $user->on($user::EVENT_AFTER_LOGIN, [$this, 'loadDBFromSession']);
        $this->loadSessionFromCookie();
    }

    /**
     * @param $basket \frontend\models\Basket
     * @return bool
     * @throws InvalidConfigException
     * @throws Exception
     */
    public function add($basket)
    {
        if (!($basket instanceof \frontend\models\Basket)) {
            throw new InvalidConfigException(sprintf('The "basket" param must be an instance of "%s"', \frontend\models\Basket::class));
        }

        if (!$basket->validate()) {
            throw new Exception(Html::errorSummary($basket));
        }

        foreach ($this->getFromAny() as $id => $item) {
            $this->delete($item->localId);
            $this->delete($item->id);
        }

        foreach ($this->getFromAny() as $id => $item) {
            if ($item->data->uid == $basket->data->uid) {
                $item->data->merge($basket->data);
                $item->data_source = $item->data->getDataForBasket()['data'];
                $this->update($item);
                $this->cache = null;
                $this->addTouristCount($basket);

                return true;
            }
        }

        $this->addTouristCount($basket);

        if (Yii::$app->user->isGuest) {
            $this->add2Cookie($basket);
            $this->add2Session($basket);
        } else {
            $this->add2DB($basket);
        }
        $this->cache = null;
        return true;
    }

    public function loadDBFromSession()
    {
        $basket = $this->getFromSession();
        foreach ($basket as &$item) {
            $item['user_id'] = Yii::$app->user->id;
        }

        Yii::$app->db->createCommand()->batchInsert(\frontend\models\Basket::tableName(), ['class', 'data_source', 'user_id'], $basket)->execute();
        $this->flushSession();
        $this->flushCookie();
    }

    /**
     * @return \frontend\models\Basket[]
     */
    public function getFromAny()
    {
        if ($this->cache) {
            return $this->cache;
        }
        if (Yii::$app->user->isGuest) {
            $items = $this->getFromSession();
            $basket = [];
            foreach ($items as $key => $item) {
                $item['localId'] = $key;
                $basket[] = new \frontend\models\Basket($item);
            }
        } else {
            $basket = $this->getFromDB();
        }

        $this->cache = $basket;

        return $basket;
    }

    /**
     * @param $basket \frontend\models\Basket
     * @throws Exception
     */
    private function add2DB($basket)
    {
        if (!$basket->save(false)) {
            throw new Exception('Ошибка добавления в корзину.');
        }
    }

    public function addTouristCount($basket)
    {
        $data = json_decode($basket->data_source);
        $count = $data->number_of_adults + $data->number_of_children + $data->number_of_baby;

        if (!Yii::$app->user->isGuest) {
            $basketTourist = BasketTourist::find()->where(['user_id' => Yii::$app->user->id])->one();
            if (!$basketTourist) {
                $basketTourist = new BasketTourist(['count' => $count]);
            } else {
                $basketTourist->count += $count;
            }

            if ($basketTourist->validate()) {
                $basketTourist->save();
            }
        } else {
            $basketTouristCount = Yii::$app->session->get('basketTourist');
            Yii::$app->session->set('basketTourist', $basketTouristCount + $count);
        }
    }

    /**
     * @return int
     */
    public function getTouristCount()
    {
        if (Yii::$app->user->isGuest) {
            return Yii::$app->session->get('basketTourist') ? Yii::$app->session->get('basketTourist') : 1;
        }

        $basketTourist = BasketTourist::find()->where(['user_id' => Yii::$app->user->id])->one();
        return $basketTourist->count;
    }

    /**
     * @return Basket[]
     */
    private function getFromDB()
    {
        return \frontend\models\Basket::find()->indexBy('id')->where(['user_id' => Yii::$app->user->id])->all();
    }

    /**
     * @param $item \frontend\models\Basket
     */
    private function add2Session($item)
    {
        $basket = $this->getFromSession();
        $basket[] = ArrayHelper::toArray($item);
        $this->setSession($basket);
    }

    /**
     * @return array
     */
    private function getFromSession()
    {
        return Yii::$app->session->get($this->sessionName, []);
    }

    /**
     *  $basket = [
     *      [
     *          'class'         => (string) item model
     *          'data_source'   => (string) json Required.
     *      ]
     *      ...
     *  ]
     * @param $basket []
     */
    private function setSession($basket)
    {
        Yii::$app->session->set($this->sessionName, $basket);
    }

    private function loadSessionFromCookie()
    {
        $basket = $this->getFromCookie();
        if (empty($this->getFromSession()) && !empty($basket)) {
            $this->setSession($basket);
        }
    }

    private function flushSession()
    {
        Yii::$app->session->remove($this->sessionName);
    }

    /**
     * @param $item \frontend\models\Basket
     */
    private function add2Cookie($item)
    {
        $basket = $this->getFromCookie();
        $basket[] = ArrayHelper::toArray($item);
        $this->setCookie($basket);
    }

    /**
     * @return array
     */
    private function getFromCookie()
    {
        return Yii::$app->request->cookies->getValue($this->cookieName, []);
    }

    /**
     *  $basket = [
     *      [
     *          'class'         => (string) item model
     *          'data_source'   => (string) json Required.
     *      ]
     *      ...
     *  ]
     * @param $basket []
     */
    private function setCookie($basket)
    {
        Yii::$app->response->cookies->add(new Cookie([
            'name' => $this->cookieName,
            'value' => $basket,
            'expire' => time() + $this->cookieExpire,
        ]));
    }

    private function flushCookie()
    {
        Yii::$app->response->cookies->remove($this->cookieName);
    }

    public function flushAll()
    {
        $this->cache = null;
        $this->flushCookie();
        $this->flushSession();
        if (!Yii::$app->user->isGuest) {
            \frontend\models\Basket::deleteAll(['user_id' => Yii::$app->user->id]);
        }
    }

    /**
     * @param $basket \frontend\models\Basket
     * @throws Exception
     */
    public function update($basket)
    {
        if (Yii::$app->user->isGuest) {
            $items = $this->getFromSession();
            $item = ArrayHelper::toArray($basket);
            $items[$basket->data->basketId] = $item;
            $this->setSession($items);
            $this->setCookie($items);
        } else {
            if (!$basket->save(false)) {
                throw new Exception('Ошибка добавления в корзину.');
            }
        }
    }

    public function delete($id)
    {
        $this->cache = null;
        if (Yii::$app->user->isGuest) {
            $basket = $this->getFromSession();
            unset($basket[$id]);
            $this->setSession($basket);
            $this->setCookie($basket);
            Yii::$app->session->set('basketTourist', 0);
        } else {
            \frontend\models\Basket::deleteAll(['id' => $id, 'user_id' => Yii::$app->user->id]);
            $this->deleteBasketTourist();
        }
    }

    public function deleteBasketTourist($isForce = false)
    {
        if (!$this->getFromAny() || $isForce) {
            Yii::$app->session->set('basketTourist', 0);
            BasketTourist::deleteAll(['user_id' => Yii::$app->user->id]);
        }
    }
}