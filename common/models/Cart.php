<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Cart model
 *
 * @property integer $id
 * @property string $session_id
 * @property integer $product_id
 * @property integer $product_size_id
 * @property integer $quantity
 * @property float $price
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property Product $product
 * @property ProductSize $productSize
 */
class Cart extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%cart}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['session_id', 'product_id', 'price', 'quantity'], 'required'],
            [['product_id', 'product_size_id', 'quantity'], 'integer'],
            [['price'], 'number', 'min' => 0],
            [['session_id'], 'string', 'max' => 100],
            [['quantity'], 'integer', 'min' => 1],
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
            'session_id' => Yii::t('app', 'Session ID'),
            'product_id' => Yii::t('app', 'Product'),
            'product_size_id' => Yii::t('app', 'Size'),
            'quantity' => Yii::t('app', 'Quantity'),
            'price' => Yii::t('app', 'Price'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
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
     * Gets query for [[ProductSize]].
     */
    public function getProductSize()
    {
        return $this->hasOne(ProductSize::class, ['id' => 'product_size_id']);
    }

    /**
     * Get cart items for session
     */
    public static function getCartItems($sessionId)
    {
        return self::find()
            ->where(['session_id' => $sessionId])
            ->with(['product', 'productSize'])
            ->all();
    }

    /**
     * Get cart count
     */
    public static function getCartCount($sessionId)
    {
        return self::find()
            ->where(['session_id' => $sessionId])
            ->sum('quantity') ?: 0;
    }

    /**
     * Get cart total
     */
    public static function getCartTotal($sessionId)
    {
        $items = self::getCartItems($sessionId);
        $total = 0;
        foreach ($items as $item) {
            $total += $item->price * $item->quantity;
        }
        return $total;
    }

    /**
     * Add item to cart
     */
    public static function addItem($sessionId, $productId, $productSizeId = null, $quantity = 1)
    {
        // Find existing cart item
        $cart = self::findOne([
            'session_id' => $sessionId,
            'product_id' => $productId,
            'product_size_id' => $productSizeId,
        ]);

        if ($cart) {
            // Update quantity
            $cart->quantity += $quantity;
        } else {
            // Create new cart item
            $cart = new self();
            $cart->session_id = $sessionId;
            $cart->product_id = $productId;
            $cart->product_size_id = $productSizeId;
            $cart->quantity = $quantity;

            // Get price
            if ($productSizeId) {
                $size = ProductSize::findOne($productSizeId);
                $cart->price = $size ? $size->price : 0;
            } else {
                $product = Product::findOne($productId);
                $cart->price = $product ? $product->getFinalPrice() : 0;
            }
        }

        return $cart->save();
    }

    /**
     * Update cart item quantity
     */
    public static function updateQuantity($id, $quantity)
    {
        $cart = self::findOne($id);
        if ($cart) {
            if ($quantity <= 0) {
                return $cart->delete();
            } else {
                $cart->quantity = $quantity;
                return $cart->save();
            }
        }
        return false;
    }

    /**
     * Remove item from cart
     */
    public static function removeItem($id)
    {
        $cart = self::findOne($id);
        return $cart ? $cart->delete() : false;
    }

    /**
     * Clear cart
     */
    public static function clearCart($sessionId)
    {
        return self::deleteAll(['session_id' => $sessionId]);
    }

    /**
     * Get subtotal for this item
     */
    public function getSubtotal()
    {
        return $this->price * $this->quantity;
    }
}
