<?php

namespace common\models;

use frontend\widgets\Price;
use yii\base\NotSupportedException;
use yii\db\ActiveRecord;
use yii\validators\RequiredValidator;

/**
 * This is the model class for table "{{%discount}}".
 *
 * @property int $id
 * @property string $class
 * @property string $start_date
 * @property string $end_date
 * @property int|null $discount_percent
 * @property float|null $discount_sum
 * @property string $condition
 *
 * @property integer $type
 */
class Discount extends ActiveRecord
{
    const TYPE_PERCENTAGE = 1;
    const TYPE_FIXED = 2;
    private $_type;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%discount}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['class', 'start_date', 'end_date', 'type'], 'required', 'message' => 'Значение не может быть пустым'],
            [['type'], 'in', 'range' => [self::TYPE_FIXED, self::TYPE_PERCENTAGE]],

            [['discount_percent'], 'integer', 'min' => 1, 'max' => 100],
            [['discount_sum'], 'number'],
            [
                'class',
                'in',
                'range' => function () {
                    return array_keys(Discount::getClasses());
                }
            ],
            ['condition', 'validateCondition'],
            ['type', 'checkDiscount'],
            ['start_date', 'date', 'format' => 'php:Y-m-d'],
            ['end_date', 'date', 'format' => 'php:Y-m-d', 'min' => $this->start_date],
        ];
    }

    public function checkDiscount($attributes, $params)
    {
        if ($this->type == self::TYPE_FIXED) {
            $validator = new RequiredValidator(['attributes' => ['discount_sum']]);
            $validator->validateAttributes($this, ['discount_sum']);
        } else {
            $validator = new RequiredValidator(['attributes' => ['discount_percent']]);
            $validator->validateAttributes($this, ['discount_percent']);
        }
    }

    public function validateCondition()
    {
        switch ($this->class) {
            case TourBasket::class:
                $this->validateTour();
                break;
            default:
                throw new NotSupportedException();
                break;
        }
    }

    public function validateTour()
    {
        if (!$this->condition['fromCountry'] && !$this->condition['toCountry']) {
            $this->addError('condition', 'Необходимо выбрать хотя бы одно условие.');
        }
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'class' => 'Тип',
            'type' => 'Вид',
            'discount_percent' => 'Процент скидки',
            'discount_sum' => 'Сумма скидки',
            'condition' => 'Условие',
            'start_date' => 'Дата начала действия',
            'end_date' => 'Дата конца действия',
        ];
    }

    public static function getClasses()
    {
        return [
            TourBasket::class => 'Туры',
        ];
    }

    public static function getFormViewNames()
    {
        return [
            TourBasket::class => '_tour',
        ];
    }

    /**
     * @return int
     */
    public function getType()
    {
        return ($this->_type ? $this->_type : ($this->discount_sum ? self::TYPE_FIXED : self::TYPE_PERCENTAGE));
    }

    /**
     * @param int $type
     */
    public function setType($type)
    {
        $this->_type = $type;
        if ($type == self::TYPE_FIXED) {
            $this->discount_percent = null;
        } else {
            $this->discount_sum = null;
        }
    }

    public static function getTypes()
    {
        return [
            self::TYPE_PERCENTAGE => 'Процент',
            self::TYPE_FIXED => 'Фиксированная',
        ];
    }

    public static function getDiscountForBasketModel($class)
    {
        $type = get_class($class);
        switch ($type) {
            case TourBasket::class:
                return self::findTourDiscount($class);
                break;
        }
    }

    private static function findTourDiscount($class)
    {
        $q = Discount::find()->where([
            'class' => TourBasket::class,
        ]);
        $startDate = date('Y-m-d', $class->startDateAsTimestamp);
        $q->andWhere(['<=', 'start_date', $startDate]);
        $q->andWhere(['>=', 'end_date', $startDate]);

        $q->andWhere(['or',
            [
                'and',
                '`condition`->"$.fromCountry" = :fromCountry',
                '`condition`->"$.toCountry" = :toCountry',
            ],
            [
                'and',
                '`condition`->"$.fromCountry" = :fromCountry',
                '`condition`->"$.toCountry" = ""',
            ],
            [
                'and',
                '`condition`->"$.fromCountry" = ""',
                '`condition`->"$.toCountry" = :toCountry',
            ],
        ], [
            ":fromCountry" => strval($class->fromCountry),
            ":toCountry" => strval($class->toCountry),
        ]);

        $allDiscounts = [];
        $biggestDiscount = (count($allDiscounts) > 0 ? $allDiscounts[0] : null);
        if (count($allDiscounts) > 1) {
            foreach ($allDiscounts as $discount) {
                if ($class->getSourcePriceWithDiscount($biggestDiscount) > $class->getSourcePriceWithDiscount($discount)) {
                    $biggestDiscount = $discount;
                }
            }
        }

        return $biggestDiscount;
    }
}
