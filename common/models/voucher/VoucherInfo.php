<?php

namespace common\models\voucher;

use Yii;

/**
 * This is the model class for table "voucher_info".
 *
 * @property int $id
 * @property string|null $voucher_first_title
 * @property string|null $voucher_second_title
 * @property string|null $voucher_third_title
 * @property string|null $voucher_four_title
 * @property string|null $voucher_four_title_bus
 * @property string|null $voucher_five_title
 * @property string|null $voucher_six_title
 * @property string|null $voucher_seven_title
 * @property string|null $transfer_first_title
 * @property string|null $transfer_second_title
 * @property string|null $visa_first_title
 * @property string|null $visa_second_title
 * @property string|null $visa_third_title
 * @property string|null $hotel_first_title
 * @property string|null $hotel_second_title
 * @property string|null $avia_first_title
 * @property string|null $avia_second_title
 * @property string|null $avia_third_title
 * @property string|null $avia_four_title
 * @property string|null $avia_five_title
 * @property string|null $avia_six_title
 * @property string|null $avia_seven_title
 * @property string|null $avia_ticket_message
 */
class VoucherInfo extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'voucher_info';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['voucher_first_title', 'voucher_second_title', 'voucher_third_title', 'voucher_four_title', 'voucher_four_title_bus',
                'voucher_five_title', 'voucher_six_title', 'voucher_seven_title', 'transfer_first_title',
                'transfer_second_title', 'visa_first_title', 'visa_second_title', 'visa_third_title',
                'hotel_first_title', 'hotel_second_title', 'avia_first_title', 'avia_second_title',
                'avia_third_title', 'avia_four_title', 'avia_five_title',
                'avia_six_title', 'avia_seven_title', 'avia_ticket_message'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'voucher_first_title' => 'Заголовок о заказе(по умолчанию - Информация о заказе)',
            'voucher_second_title' => 'Заголовок о проживании(по умолчанию - Информация о проживании)',
            'voucher_third_title' => 'Заголовок о деталях тура(по умолчанию - Детали о туре)',
            'voucher_four_title' => 'Заголовок о деталях полета(по умолчанию - Детали полета)',
            'voucher_four_title_bus' => 'Заголовок о деталях переезда(по умолчанию - Детали переезда)',
            'voucher_five_title' => 'Заголовок о туристах(по умолчанию - Информация о туристах)',
            'voucher_six_title' => 'Заголовок о трансфере(по умолчанию - Трансфер)',
            'voucher_seven_title' => 'Заголовок о дополнительной информации (по умолчанию - Дополнительная информация)',
            'transfer_first_title' => 'Заголовок о заказе (по умолчанию - Информация о заказе)',
            'transfer_second_title' => 'Заголовок о трансфере (по умолчанию - Детали трансфера)',
            'visa_first_title' => 'Заголовок о заказе (по умолчанию - Информация о заказе)',
            'visa_second_title' => 'Заголовок о визе (по умолчанию - Детали визы)',
            'visa_third_title' => 'Заголовок о туристах (по умолчанию - Информация по туристам)',
            'hotel_first_title' => 'Заголовок о заказе (по умолчанию - Информация о заказе)',
            'hotel_second_title' => 'Заголовок об отеле (по умолчанию - Детали про отель)',
            'avia_first_title' => 'Заголовок о ваучере (по умолчанию - Информация по ваучеру)',
            'avia_second_title' => 'Заголовок о туристах (по умолчанию - Информация по туристам)',
            'avia_third_title' => 'Заголовок о рейсе (по умолчанию - Данные по рейсу)',
            'avia_four_title' => 'Заголовок об обратном вылете (по умолчанию - Обратный вылет)',
            'avia_five_title' => 'Заголовок о перелете (по умолчанию - Перелет)',
            'avia_six_title' => 'Заголовок о цене (по умолчанию - Цена)',
            'avia_seven_title' => 'Заголовок об условии билета (по умолчанию - Условия билета)',
            'avia_ticket_message' => 'Сообщение в конце ваучера (по умолчанию - Этот билет не подлежит возврату и на него распространяются правила и условия.)',
        ];
    }
}