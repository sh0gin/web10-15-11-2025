<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "way".
 *
 * @property int $id
 * @property string $end
 * @property string $start
 * @property int $length
 *
 * @property Route[] $routes
 */
class Way extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'way';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['end', 'start', 'length'], 'required'],
            [['length'], 'integer'],
            [['end', 'start'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'end' => 'Конец',
            'start' => 'Начало',
            'length' => 'Длина',
        ];
    }

    /**
     * Gets query for [[Routes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoutes()
    {
        return $this->hasMany(Route::class, ['way_id' => 'id']);
    }

}
