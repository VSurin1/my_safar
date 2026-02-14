<?php

namespace partners\frontend\models\forms;

use frontend\models\PartnerTeamMember;
use partners\frontend\models\User;
use Yii;

/**
 * AgentManagerForm model
 *
 * @property integer $id
 * @property string $name
 * @property string $lastname
 * @property string $phone
 * @property string $address
 * @property string $email
 * @property integer $country_id
 * @property integer $memberRole
 * @property string $password
 *
 * @property string $statusText
 * @property int $daysSinceRegistration
 * @property string $fullName
 */
class AgentManagerForm extends User
{
    public $password;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            ['email', 'required', 'message' => 'Заполните ' . $this->attributeLabels('email')],
            ['name', 'required', 'message' => 'Заполните ' . $this->attributeLabels('name')],
            ['lastname', 'required', 'message' => 'Заполните ' . $this->attributeLabels('lastname')],
            ['phone', 'required', 'message' => 'Заполните ' . $this->attributeLabels('phone')],
            ['memberRole', 'required', 'message' => 'Заполните ' . $this->attributeLabels('memberRole')],
            [['memberRole'], 'in', 'range' => ['agent', 'manager']],
            [['memberRole', 'password', 'address'], 'string', 'max' => 255],
            [['country_id'], 'integer'],
            [
                'email',
                'unique',
                'targetClass' => User::className(),
                'filter' => function ($query) {
                    if (!$this->isNewRecord) {
                        $query->andWhere(['<>', 'id', $this->id]);
                    }
                },
                'message' => 'Этот email уже занят. Пожалуйста, выберите другой.'
            ],
        ]);
    }

    public function attributeLabels($attribute = false)
    {
        $data = [
            'email' => 'Email',
            'name' => 'Имя',
            'lastname' => 'Фамилия',
            'phone' => 'Номер телефона',
            'country_id' => 'Страна',
            'site' => 'Сайт',
            'address' => 'Адрес',
            'card_number' => 'Номер карты',
            'bank_name' => 'Название банка',
            'company_name' => 'Компания',
            'desc' => 'Описание',
            'post_code' => 'Почтовый индекс',
            'img' => 'Картинка',
            'status' => 'Статус',
            'memberRole' => 'Роль пользователя',
            'password' => 'Пароль',
        ];

        return $data[$attribute] ?? $data;
    }

    /**
     * Регистрация нового юзера
     *
     * @return bool
     */
    public function signup(): ?bool
    {
        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            $this->createMember();
            $this->linkMemberToPartner();

            $transaction->commit();

            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage());
            return false;
        }
    }

    /**
     * Регистрируем сотрудника
     *
     * @return void
     * @throws \Exception
     */
    private function createMember()
    {
        $this->status = $this::STATUS_ACTIVE;
        $this->setPassword($this->password);
        $this->generateAuthKey();
        if (!$this->save()) {
            throw new \Exception('Ошибка регистрации пользователя');
        }
    }

    /**
     * Сотрудника закрепляем за партнером
     *
     * @return void
     * @throws \Exception
     */
    private function linkMemberToPartner()
    {
        $partnerTeamMember = new PartnerTeamMember([
            'partner_id' => \Yii::$app->user->identity->id,
            'member_id' => $this->id,
        ]);

        if (!$partnerTeamMember->save()) {
            throw new \Exception('Failed to save partner team member.');
        }
    }

}