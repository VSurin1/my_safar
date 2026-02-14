<?php

namespace partners\frontend\models\rbac;

use yii\base\Model;

class RBAC extends Model
{
    const ROLE_AGENT = 'agent';
    const ROLE_MANAGER = 'manager';

    public static function getMemberRoles(): array
    {
        return [
            self::ROLE_MANAGER => 'Менеджер',
            self::ROLE_AGENT => 'Агент',
        ];
    }
}
