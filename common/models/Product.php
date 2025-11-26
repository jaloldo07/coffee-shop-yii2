<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\SluggableBehavior;

/**
 * Product model
 *
 * @property integer $id
 * @property integer $category_id
 * @property string $name_en
 * @property string $name_uz
 * @property string $name_ru
 * @property string $slug
 * @property string $description_en
 * @property string $description_uz
 * @property string $description_ru
 * @property string $nutrition_info_en
 * @property string $nutrition_info_uz
 * @property string $nutrition_info_ru
 * @property string $image
 * @property float $price
 * @property float $discount_price
 * @property boolean $is_featured
 * @property integer $view_count
 * @property integer $status
 * @property integer $sort_order
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property Category $category
 * @property ProductSize[] $sizes
 * @property ProductGallery[] $gallery
 */
class Product extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%product}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            [
                'class' => SluggableBehavior::class,
                'attribute' => 'name_en',
                'slugAttribute' => 'slug',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['category_id', 'name_en', 'name_uz', 'name_ru', 'price'], 'required'],
            [['category_id', 'view_count', 'status', 'sort_order'], 'integer'],
            [['description_en', 'description_uz', 'description_ru'], 'string'],
            [['nutrition_info_en', 'nutrition_info_uz', 'nutrition_info_ru'], 'string'],
            [['price', 'discount_price'], 'number', 'min' => 0],
            [['is_featured'], 'boolean'],
            [['name_en', 'name_uz', 'name_ru', 'slug', 'image'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['is_featured'], 'default', 'value' => false],
            [['view_count', 'sort_order'], 'default', 'value' => 0],
            ['slug', 'unique'],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, gif, webp', 'maxSize' => 1024 * 1024 * 2],
            ['category_id', 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'category_id' => Yii::t('app', 'Category'),
            'name_en' => Yii::t('app', 'Name (EN)'),
            'name_uz' => Yii::t('app', 'Name (UZ)'),
            'name_ru' => Yii::t('app', 'Name (RU)'),
            'slug' => Yii::t('app', 'Slug'),
            'description_en' => Yii::t('app', 'Description (EN)'),
            'description_uz' => Yii::t('app', 'Description (UZ)'),
            'description_ru' => Yii::t('app', 'Description (RU)'),
            'nutrition_info_en' => Yii::t('app', 'Nutrition Info (EN)'),
            'nutrition_info_uz' => Yii::t('app', 'Nutrition Info (UZ)'),
            'nutrition_info_ru' => Yii::t('app', 'Nutrition Info (RU)'),
            'image' => Yii::t('app', 'Image'),
            'price' => Yii::t('app', 'Price'),
            'discount_price' => Yii::t('app', 'Discount Price'),
            'is_featured' => Yii::t('app', 'Featured'),
            'view_count' => Yii::t('app', 'Views'),
            'status' => Yii::t('app', 'Status'),
            'sort_order' => Yii::t('app', 'Sort Order'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Category]].
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[Sizes]].
     */
    public function getSizes()
    {
        return $this->hasMany(ProductSize::class, ['product_id' => 'id'])
            ->where(['status' => ProductSize::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * Gets query for [[Gallery]].
     */
    public function getGallery()
    {
        return $this->hasMany(ProductGallery::class, ['product_id' => 'id'])
            ->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * Get localized name
     */
    public function getName()
    {
        $lang = Yii::$app->language;
        $attribute = 'name_' . $lang;
        return $this->$attribute ?? $this->name_en;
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
     * Get localized nutrition info
     */
    public function getNutritionInfo()
    {
        $lang = Yii::$app->language;
        $attribute = 'nutrition_info_' . $lang;
        return $this->$attribute ?? $this->nutrition_info_en;
    }

    /**
     * Get final price (with discount if available)
     */
    public function getFinalPrice()
    {
        if ($this->discount_price && $this->discount_price < $this->price) {
            return $this->discount_price;
        }
        return $this->price;
    }

    /**
     * Check if product has discount
     */
    public function hasDiscount()
    {
        return $this->discount_price && $this->discount_price < $this->price;
    }

    /**
     * Get discount percentage
     */
    public function getDiscountPercentage()
    {
        if ($this->hasDiscount()) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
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
            self::STATUS_INACTIVE => Yii::t('app', 'Inactive'),
            self::STATUS_ACTIVE => Yii::t('app', 'Active'),
        ];
    }

    /**
     * Get featured products
     */
    public static function getFeaturedProducts($limit = 6)
    {
        return self::find()
            ->where(['status' => self::STATUS_ACTIVE, 'is_featured' => true])
            ->orderBy(['sort_order' => SORT_ASC])
            ->limit($limit)
            ->all();
    }

    /**
     * Upload image
     */
    public function upload()
    {
        if ($this->imageFile) {
            $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
            $path = Yii::getAlias('@frontend/web/uploads/products/');

            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }

            if ($this->imageFile->saveAs($path . $filename)) {
                // Delete old image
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
            return Yii::getAlias('@web/uploads/products/' . $this->image);
        }
        return Yii::getAlias('@web/images/no-image.png');
    }

    /**
     * Increment view count
     */
    public function incrementViewCount()
    {
        $this->updateCounters(['view_count' => 1]);
    }

    /**
     * Before delete
     */
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        // Delete image
        if ($this->image) {
            $path = Yii::getAlias('@frontend/web/uploads/products/' . $this->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Delete gallery images
        foreach ($this->gallery as $galleryItem) {
            $galleryItem->delete();
        }

        // Delete sizes
        foreach ($this->sizes as $size) {
            $size->delete();
        }

        return true;
    }

}
