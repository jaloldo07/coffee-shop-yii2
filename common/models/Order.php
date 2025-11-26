<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Order model
 *
 * @property integer $id
 * @property string $order_number
 * @property string $customer_name
 * @property string $customer_phone
 * @property string $customer_email
 * @property string $delivery_address
 * @property string $delivery_city
 * @property string $delivery_zone
 * @property string $payment_method
 * @property string $payment_status
 * @property float $subtotal
 * @property float $delivery_fee
 * @property float $discount_amount
 * @property float $total_amount
 * @property string $status
 * @property string $notes
 * @property string $admin_notes
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property OrderItem[] $items
 */
class Order extends ActiveRecord
{
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_PREPARING = 'preparing';
    const STATUS_ON_WAY = 'on_way';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    const PAYMENT_CASH = 'cash';
    const PAYMENT_ONLINE = 'online';

    const PAYMENT_STATUS_PENDING = 'pending';
    const PAYMENT_STATUS_PAID = 'paid';
    const PAYMENT_STATUS_FAILED = 'failed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%order}}';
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
            [['customer_name', 'customer_phone', 'delivery_address', 'payment_method', 'subtotal', 'total_amount'], 'required'],
            [['delivery_address', 'notes', 'admin_notes'], 'string'],
            [['subtotal', 'delivery_fee', 'discount_amount', 'total_amount'], 'number'],
            [['order_number', 'payment_method', 'payment_status', 'status'], 'string', 'max' => 20],
            [['customer_name', 'customer_phone', 'customer_email', 'delivery_city', 'delivery_zone'], 'string', 'max' => 255],
            ['customer_email', 'email'],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['payment_status'], 'default', 'value' => self::PAYMENT_STATUS_PENDING],
            [['delivery_fee', 'discount_amount'], 'default', 'value' => 0],
            ['order_number', 'unique'],
            ['payment_method', 'in', 'range' => [self::PAYMENT_CASH, self::PAYMENT_ONLINE]],
            ['status', 'in', 'range' => [self::STATUS_PENDING, self::STATUS_ACCEPTED, self::STATUS_PREPARING, self::STATUS_ON_WAY, self::STATUS_DELIVERED, self::STATUS_CANCELLED]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'order_number' => Yii::t('app', 'Order Number'),
            'customer_name' => Yii::t('app', 'Customer Name'),
            'customer_phone' => Yii::t('app', 'Customer Phone'),
            'customer_email' => Yii::t('app', 'Customer Email'),
            'delivery_address' => Yii::t('app', 'Delivery Address'),
            'delivery_city' => Yii::t('app', 'City'),
            'delivery_zone' => Yii::t('app', 'Zone'),
            'payment_method' => Yii::t('app', 'Payment Method'),
            'payment_status' => Yii::t('app', 'Payment Status'),
            'subtotal' => Yii::t('app', 'Subtotal'),
            'delivery_fee' => Yii::t('app', 'Delivery Fee'),
            'discount_amount' => Yii::t('app', 'Discount'),
            'total_amount' => Yii::t('app', 'Total Amount'),
            'status' => Yii::t('app', 'Status'),
            'notes' => Yii::t('app', 'Customer Notes'),
            'admin_notes' => Yii::t('app', 'Admin Notes'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Items]].
     */
    public function getItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        $statuses = self::getStatusList();
        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get status list
     */
    public static function getStatusList()
    {
        return [
            self::STATUS_PENDING => Yii::t('app', 'Pending'),
            self::STATUS_ACCEPTED => Yii::t('app', 'Accepted'),
            self::STATUS_PREPARING => Yii::t('app', 'Preparing'),
            self::STATUS_ON_WAY => Yii::t('app', 'On the Way'),
            self::STATUS_DELIVERED => Yii::t('app', 'Delivered'),
            self::STATUS_CANCELLED => Yii::t('app', 'Cancelled'),
        ];
    }

    /**
     * Get payment method label
     */
    public function getPaymentMethodLabel()
    {
        $methods = self::getPaymentMethodList();
        return $methods[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Get payment method list
     */
    public static function getPaymentMethodList()
    {
        return [
            self::PAYMENT_CASH => Yii::t('app', 'Cash on Delivery'),
            self::PAYMENT_ONLINE => Yii::t('app', 'Online Payment'),
        ];
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabel()
    {
        $statuses = self::getPaymentStatusList();
        return $statuses[$this->payment_status] ?? $this->payment_status;
    }

    /**
     * Get payment status list
     */
    public static function getPaymentStatusList()
    {
        return [
            self::PAYMENT_STATUS_PENDING => Yii::t('app', 'Pending'),
            self::PAYMENT_STATUS_PAID => Yii::t('app', 'Paid'),
            self::PAYMENT_STATUS_FAILED => Yii::t('app', 'Failed'),
        ];
    }

    /**
     * Generate order number
     */
    public static function generateOrderNumber()
    {
        do {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while (self::findOne(['order_number' => $orderNumber]));
        
        return $orderNumber;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'bg-secondary';
            case self::STATUS_ACCEPTED:
                return 'bg-info';
            case self::STATUS_PREPARING:
                return 'bg-primary';
            case self::STATUS_ON_WAY:
                return 'bg-warning';
            case self::STATUS_DELIVERED:
                return 'bg-success';
            case self::STATUS_CANCELLED:
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }

    /**
     * Before save
     */
    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($insert && !$this->order_number) {
            $this->order_number = self::generateOrderNumber();
        }

        return true;
    }
}
