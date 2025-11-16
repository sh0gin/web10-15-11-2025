<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "route".
 *
 * @property int $id
 * @property int $number
 * @property int $users_in_day
 * @property int $count_stop
 * @property int $count_cars
 * @property int $type_transport_id
 * @property int $way_id
 *
 * @property TypeTransport $typeTransport
 * @property Way $way
 */
class Route extends \yii\db\ActiveRecord
{
    public $choise;
    public $time;
    public $way;
    public $average_speed;
    public $title;
    public $length;
    public $cost;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'route';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['number', 'users_in_day', 'count_stop', 'count_cars', 'type_transport_id', 'way_id'], 'required'],
            [['number', 'users_in_day', 'count_stop', 'count_cars', 'type_transport_id', 'way_id'], 'integer'],
            [['type_transport_id'], 'exist', 'skipOnError' => true, 'targetClass' => TypeTransport::class, 'targetAttribute' => ['type_transport_id' => 'id']],
            [['way_id'], 'exist', 'skipOnError' => true, 'targetClass' => Way::class, 'targetAttribute' => ['way_id' => 'id']],
            ['choise', 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'number' => 'Номер',
            'users_in_day' => 'Пользователей в день',
            'count_stop' => 'Количество остановок',
            'count_cars' => 'Количество машин на маршруте',
            'type_transport_id' => 'Вид транспорта',
            'way_id' => 'Направление',
            'choise' => 'Выберите направление',
            'time' => 'Время ожидания в минутах',
            'way' => 'Маршрут',
            'average_speed' => 'Средняя скорость',
            'title' => 'Вид транспорта',
            'length' => 'Длина маршрута(км)',
            'cost' => 'Всего заработанно денег',
        ];
    }

    /**
     * Gets query for [[TypeTransport]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTypeTransport()
    {
        return $this->hasOne(TypeTransport::class, ['id' => 'type_transport_id']);
    }

    /**
     * Gets query for [[Way]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWay()
    {
        return $this->hasOne(Way::class, ['id' => 'way_id']);
    }

}
