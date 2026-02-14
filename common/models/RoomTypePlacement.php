<?php

namespace common\models;

use common\behaviors\translator\TranslateChatGtpBehavior;
use yii\helpers\ArrayHelper;
use Yii;

/**
 * This is the model class for table "room_type_placement".
 *
 * @property int $id
 * @property string $name
 * @property int $count
 * @property integer|null $is_deleted
 */
class RoomTypePlacement extends \yii\db\ActiveRecord
{
    const IS_DELETED = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'room_type_placement';
    }

    public function behaviors()
    {
        return [
            'translateChatGtp' => [
                'class' => TranslateChatGtpBehavior::class,
                'attributes' => Yii::$app->params['translateTables'][self::tableName()],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'count'], 'required', 'message' => 'Значение не может быть пустым'],
            [['count'], 'integer', 'min' => 1],
            [['name'], 'string', 'max' => 255],
            ['name', 'unique', 'message' => 'Это значение уже используется. Пожалуйста, выберите другое.'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'count' => 'Кол-во мест',
        ];
    }

    public static function getPackagesForDropdown()
    {
        $data = ArrayHelper::getColumn(
            self::find()
                ->select(['name', 'id'])
                ->where(['is', 'is_deleted', new \yii\db\Expression('null')])
                ->orderBy(['count' => SORT_ASC, 'id' => SORT_ASC])
                ->indexBy('id')
                ->all(), 'name');

        return $data;
    }

    /**
     * Normalizes `tour_core_type_rooms.room_id` values to actual `room_type_placement.id`.
     *
     * Old data could store "count" (1..4) instead of a real FK id.
     *
     * @param int[] $rawIds
     * @return int[]
     */
    public static function normalizeIds(array $rawIds): array
    {
        $rawIds = array_values(array_unique(array_filter(array_map('intval', $rawIds), static fn($v) => $v > 0)));
        if (empty($rawIds)) {
            return [];
        }

        try {
            $existingIds = (new \yii\db\Query())
                ->select('id')
                ->from(self::tableName())
                ->where(['id' => $rawIds])
                ->column();
            $existingIds = array_map('intval', $existingIds);

            $missing = array_values(array_diff($rawIds, $existingIds));
            if (!$missing) {
                sort($existingIds);
                return $existingIds;
            }

            // Map legacy counts -> placement ids (requires `count` column).
            $byCountIds = (new \yii\db\Query())
                ->select('id')
                ->from(self::tableName())
                ->where(['count' => $missing])
                ->column();

            $all = array_values(array_unique(array_merge($existingIds, array_map('intval', $byCountIds))));
            sort($all);
            return $all;
        } catch (\Throwable $e) {
            // If schema isn't migrated yet, return as-is.
            sort($rawIds);
            return $rawIds;
        }
    }

    public static function normalizeId(int $rawId): int
    {
        $ids = self::normalizeIds([$rawId]);
        return $ids ? (int)$ids[0] : $rawId;
    }

    public function getParentRoomTypePlacementPrice($partnerId)
    {
        $model = PaRoomTypePlacement::findOne(['partner_id' => $partnerId, 'room_id' => $this->id]);
        return $model ? $model->price : 0;
    }

    /**
     * @param string $name
     *
     * @return string
     */
    public static function getTypeRoom(string $name): string
    {
        $room = preg_replace('/[^0-9]/', '', $name);

        $result = [
            1 => 'SGL',
            2 => 'DBL',
            3 => 'TRPL',
            4 => 'QDPL',
        ];

        return $result[$room] ?? '';
    }

    /**
     * @param int $id
     * @return RoomTypePlacement|null
     */
    public static function getRoomTypePlacement(int $id): ?RoomTypePlacement
    {
        return self::findOne($id);
    }
}
