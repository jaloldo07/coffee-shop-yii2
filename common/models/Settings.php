<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Settings model
 *
 * @property integer $id
 * @property string $key
 * @property string $value
 * @property string $description
 * @property string $group
 * @property integer $updated_at
 */
class Settings extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%settings}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['key'], 'required'],
            [['value'], 'string'],
            [['updated_at'], 'integer'],
            [['key', 'group'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 255],
            ['key', 'unique'],
            [['updated_at'], 'default', 'value' => time()],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'key' => Yii::t('app', 'Key'),
            'value' => Yii::t('app', 'Value'),
            'description' => Yii::t('app', 'Description'),
            'group' => Yii::t('app', 'Group'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Get setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = self::findOne(['key' => $key]);
        return $setting ? $setting->value : $default;
    }

    /**
     * Set setting value
     */
    public static function set($key, $value, $description = null, $group = null)
    {
        $setting = self::findOne(['key' => $key]);
        if (!$setting) {
            $setting = new self();
            $setting->key = $key;
            $setting->description = $description;
            $setting->group = $group;
        }
        $setting->value = $value;
        $setting->updated_at = time();
        return $setting->save();
    }

    /**
     * Get settings by group
     */
    public static function getByGroup($group)
    {
        $settings = self::find()->where(['group' => $group])->all();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->key] = $setting->value;
        }
        return $result;
    }

    /**
     * Before save
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $this->updated_at = time();
        return true;
    }
}
