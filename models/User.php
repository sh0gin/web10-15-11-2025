<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $login
 * @property string $email
 * @property string $username
 * @property string $password
 * @property string $authKey
 * @property string $phone
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
    public function validatePassword($password) {
        return Yii::$app->security->validatePassword($password, $this->password);
    }
    public $passwordRepeat;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['login', 'email', 'username', 'password',  'phone'], 'required'],
            [['login', 'email', 'username', 'password',  'phone'], 'string', 'max' => 255],
            ['passwordRepeat', 'compare', 'compareAttribute' => 'password'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'login' => 'Логин',
            'email' => 'Почта',
            'username' => 'ФИО',
            'password' => 'Пароль',
            'passwordRepeat' => 'Повтор пароля',
            'authKey' => '',
            'phone' => 'Телефон',
        ];
    }

    public static function findByUsername($login) {
        return static::findOne(['login' => $login]);
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }

}
