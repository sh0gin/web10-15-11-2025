<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "type_transport".
 *
 * @property int $id
 * @property int $average_speed
 * @property string $title
 * @property int $count_car
 * @property int $cost
 *
 * @property Route[] $routes
 */
class TypeTransport extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'type_transport';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['average_speed', 'title', 'count_car', 'cost'], 'required'],
            [['average_speed', 'count_car', 'cost'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'average_speed' => 'Средняя скорость',
            'title' => 'Название',
            'count_car' => 'Количество машин',
            'cost' => 'Стоимость',
        ];
    }

    /**
     * Gets query for [[Routes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoutes()
    {
        return $this->hasMany(Route::class, ['type_transport_id' => 'id']);
    }

}
