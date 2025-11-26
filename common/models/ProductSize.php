<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * ProductSize model
 *
 * @property integer $id
 * @property integer $product_id
 * @property string $size_name_en
 * @property string $size_name_uz
 * @property string $size_name_ru
 * @property string $size_value
 * @property float $price
 * @property integer $sort_order
 * @property integer $status
 *
 * @property Product $product
 */
class ProductSize extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%product_size}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id', 'size_name_en', 'size_name_uz', 'size_name_ru', 'size_value', 'price'], 'required'],
            [['product_id', 'sort_order', 'status'], 'integer'],
            [['price'], 'number', 'min' => 0],
            [['size_name_en', 'size_name_uz', 'size_name_ru', 'size_value'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['sort_order'], 'default', 'value' => 0],
            ['product_id', 'exist', 'skipOnError' => true, 'targetClass' => Product::class, 'targetAttribute' => ['product_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'product_id' => Yii::t('app', 'Product'),
            'size_name_en' => Yii::t('app', 'Size Name (EN)'),
            'size_name_uz' => Yii::t('app', 'Size Name (UZ)'),
            'size_name_ru' => Yii::t('app', 'Size Name (RU)'),
            'size_value' => Yii::t('app', 'Size Value'),
            'price' => Yii::t('app', 'Price'),
            'sort_order' => Yii::t('app', 'Sort Order'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Product]].
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * Get localized size name
     */
    public function getSizeName()
    {
        $lang = Yii::$app->language;
        $attribute = 'size_name_' . $lang;
        return $this->$attribute ?? $this->size_name_en;
    }

    /**
     * Get full size display (name + value)
     */
    public function getFullSize()
    {
        return $this->getSizeName() . ' (' . $this->size_value . ')';
    }
}
