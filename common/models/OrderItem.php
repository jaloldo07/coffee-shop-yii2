<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * OrderItem model
 *
 * @property integer $id
 * @property integer $order_id
 * @property integer $product_id
 * @property integer $product_size_id
 * @property string $product_name
 * @property string $product_size_name
 * @property float $price
 * @property integer $quantity
 * @property float $subtotal
 *
 * @property Order $order
 * @property Product $product
 * @property ProductSize $productSize
 */
class OrderItem extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order_item}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['order_id', 'product_id', 'product_name', 'price', 'quantity', 'subtotal'], 'required'],
            [['order_id', 'product_id', 'product_size_id', 'quantity'], 'integer'],
            [['price', 'subtotal'], 'number', 'min' => 0],
            [['product_name', 'product_size_name'], 'string', 'max' => 255],
            ['order_id', 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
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
            'order_id' => Yii::t('app', 'Order'),
            'product_id' => Yii::t('app', 'Product'),
            'product_size_id' => Yii::t('app', 'Size'),
            'product_name' => Yii::t('app', 'Product Name'),
            'product_size_name' => Yii::t('app', 'Size'),
            'price' => Yii::t('app', 'Price'),
            'quantity' => Yii::t('app', 'Quantity'),
            'subtotal' => Yii::t('app', 'Subtotal'),
        ];
    }

    /**
     * Gets query for [[Order]].
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }

    /**
     * Gets query for [[Product]].
     */
    public function getProduct()
    {
        return $this->hasOne(Product::class, ['id' => 'product_id']);
    }

    /**
     * Gets query for [[ProductSize]].
     */
    public function getProductSize()
    {
        return $this->hasOne(ProductSize::class, ['id' => 'product_size_id']);
    }
}
