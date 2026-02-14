<?php

namespace common\models\service\query;

use common\models\service\AdditionalService;

/**
 * This is the ActiveQuery class for [[\common\models\service\AdditionalService]].
 *
 * @see AdditionalService
 */
class AdditionalServiceQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function allTransfer($db = null)
    {
        return self::where(['enabled_in_transfer' => 1])->all($db);
    }

    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function allVisa($db = null)
    {
        return self::where(['enabled_in_visa' => 1])->all($db);
    }

    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function allTour($db = null)
    {
        return self::where(['enabled_in_tour' => 1])->all($db);
    }

    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function allAviaTicket($db = null)
    {
        return self::where(['enabled_in_avia_ticket' => 1])->all($db);
    }

    /**
     * {@inheritdoc}
     * @return AdditionalService[]|array
     */
    public function allHotel($db = null)
    {
        return self::where(['enabled_in_hotel' => 1])->all($db);
    }

    /**
     * {@inheritdoc}
     * @return \common\models\service\AdditionalService|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
