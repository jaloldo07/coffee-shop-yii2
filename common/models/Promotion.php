<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Promotion model
 *
 * @property integer $id
 * @property string $title_en
 * @property string $title_uz
 * @property string $title_ru
 * @property string $description_en
 * @property string $description_uz
 * @property string $description_ru
 * @property string $image
 * @property string $discount_type
 * @property float $discount_value
 * @property float $min_order_amount
 * @property integer $start_date
 * @property integer $end_date
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 */
class Promotion extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    const TYPE_PERCENTAGE = 'percentage';
    const TYPE_FIXED = 'fixed';

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%promotion}}';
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
            [['title_en', 'title_uz', 'title_ru', 'discount_type', 'discount_value', 'start_date', 'end_date'], 'required'],
            [['description_en', 'description_uz', 'description_ru'], 'string'],
            [['discount_value', 'min_order_amount'], 'number', 'min' => 0],
            [['start_date', 'end_date', 'status'], 'integer'],
            [['title_en', 'title_uz', 'title_ru', 'image', 'discount_type'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            ['discount_type', 'in', 'range' => [self::TYPE_PERCENTAGE, self::TYPE_FIXED]],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, gif, webp', 'maxSize' => 1024 * 1024 * 2],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title_en' => Yii::t('app', 'Title (EN)'),
            'title_uz' => Yii::t('app', 'Title (UZ)'),
            'title_ru' => Yii::t('app', 'Title (RU)'),
            'description_en' => Yii::t('app', 'Description (EN)'),
            'description_uz' => Yii::t('app', 'Description (UZ)'),
            'description_ru' => Yii::t('app', 'Description (RU)'),
            'image' => Yii::t('app', 'Image'),
            'discount_type' => Yii::t('app', 'Discount Type'),
            'discount_value' => Yii::t('app', 'Discount Value'),
            'min_order_amount' => Yii::t('app', 'Minimum Order Amount'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Get localized title
     */
    public function getTitle()
    {
        $lang = Yii::$app->language;
        $attribute = 'title_' . $lang;
        return $this->$attribute ?? $this->title_en;
    }

    /**
     * Get localized description
     */
    public function getDescription()
    {
        $lang = Yii::$app->language;
        $attribute = 'description_' . $lang;
        return $this->$attribute ?? $this->description_en;
    }

    /**
     * Check if promotion is active
     */
    public function isActive()
    {
        $now = time();
        return $this->status == self::STATUS_ACTIVE 
            && $this->start_date <= $now 
            && $this->end_date >= $now;
    }

    /**
     * Calculate discount
     */
    public function calculateDiscount($amount)
    {
        if (!$this->isActive()) {
            return 0;
        }

        if ($this->min_order_amount && $amount < $this->min_order_amount) {
            return 0;
        }

        if ($this->discount_type == self::TYPE_PERCENTAGE) {
            return ($amount * $this->discount_value) / 100;
        } else {
            return $this->discount_value;
        }
    }

    /**
     * Get active promotions
     */
    public static function getActivePromotions()
    {
        $now = time();
        return self::find()
            ->where(['status' => self::STATUS_ACTIVE])
            ->andWhere(['<=', 'start_date', $now])
            ->andWhere(['>=', 'end_date', $now])
            ->all();
    }

    /**
     * Upload image
     */
    public function upload()
    {
        if ($this->imageFile) {
            $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
            $path = Yii::getAlias('@frontend/web/uploads/promotions/');
            
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
            
            if ($this->imageFile->saveAs($path . $filename)) {
                if ($this->image && file_exists($path . $this->image)) {
                    unlink($path . $this->image);
                }
                $this->image = $filename;
                return true;
            }
        }
        return false;
    }

    /**
     * Get image URL
     */
    public function getImageUrl()
    {
        if ($this->image) {
            return Yii::getAlias('@web/uploads/promotions/' . $this->image);
        }
        return Yii::getAlias('@web/images/no-image.png');
    }

    /**
     * Before delete
     */
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        if ($this->image) {
            $path = Yii::getAlias('@frontend/web/uploads/promotions/' . $this->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        return true;
    }
}
