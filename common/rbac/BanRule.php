<?php

namespace common\rbac;

use common\models\RBAC;
use common\models\User;
use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\rbac\Rule;

class BanRule extends Rule
{
    public $name = 'canBan';
    /**
     * @var User
     */
    private $targetUser;
    /**
     * @var User
     */
    private $user;

    /**
     * @inheritDoc
     */
    public function execute($user, $item, $params)
    {
        if (!isset($params['targetUser']) || !($params['targetUser'] instanceof User)) {
            throw new InvalidConfigException('$params[\'targetUser\'] must be ' . User::class);
        }
        $this->targetUser = $params['targetUser'];
        $this->user = User::findOne($user);
        return Yii::$app->authManager->checkAccess($user, RBAC::PERMISSION_MANAGE_USER) &&
            !$this->isMyself() &&
            $this->checkPermissions();
    }

    private function isMyself()
    {
        return $this->user->id == $this->targetUser->id;
    }

    private function checkPermissions()
    {
        foreach (ArrayHelper::getColumn($this->targetUser->roles, 'name') as $role) {
            if (!Yii::$app->authManager->checkAccess($this->user->id, $role)) {
                return false;
            }
        }
        return true;
    }
}