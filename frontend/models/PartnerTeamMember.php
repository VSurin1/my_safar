<?php

namespace frontend\models;

use yii\db\ActiveRecord;
use partners\frontend\models\User;
use partners\frontend\models\rbac\RBAC;

/**
 * Модель для таблицы 'pa_partner_team_members'.
 *
 * @property int $partner_id
 * @property int $member_id
 * @property User $member
 * @property User $members[]
 * @property User $partner
 */
class PartnerTeamMember extends ActiveRecord
{
    public $filterMember;

    /**
     * Возвращает имя таблицы в базе данных.
     *
     * @return string
     */
    public static function tableName(): string
    {
        return '{{%pa_partner_team_members}}';
    }

    /**
     * Правила валидации атрибутов модели.
     *
     * @return array
     */
    public function rules()
    {
        return [
            [['partner_id', 'member_id'], 'required'],
            [['partner_id', 'member_id'], 'integer'],
        ];
    }

    /**
     * Метки атрибутов модели для отображения.
     *
     * @return array
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'partner_id' => 'Партенр',
            'member_id' => 'Сотрудник',
        ];
    }

    public function getPartner()
    {
        return $this->hasOne(User::class, ['id' => 'partner_id']);
    }

    public function getMember()
    {
        return $this->hasOne(User::class, ['id' => 'member_id']);
    }

    public function getMembers()
    {
        return $this->hasMany(User::class, ['id' => 'member_id']);
    }

    public static function getMembersForDropdown()
    {
        $query = self::find()
            ->alias('ptm')
            ->select(['pa_user.name', 'pa_user.id', 'pa_user.memberRole'])
            ->joinWith(['members'])
            ->indexBy('id')
            ->asArray();

        $result = [
            '0' => 'Все заказы',
        ];
        foreach ($query->all() as $item) {
            $role = $item['memberRole'] == RBAC::ROLE_AGENT ? 'Агент' : 'Менеджер';

            $result[$item['id']] = 'Заказы ' . $item['name'] . ' ('.$role.')';
        }

        return $result;
    }
}