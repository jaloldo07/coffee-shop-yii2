<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\SluggableBehavior;
use yii\helpers\ArrayHelper;

/**
 * Category model
 *
 * @property integer $id
 * @property string $name_en
 * @property string $name_uz
 * @property string $name_ru
 * @property string $slug
 * @property string $description_en
 * @property string $description_uz
 * @property string $description_ru
 * @property string $image
 * @property integer $sort_order
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 *
 * @property Product[] $products
 */
class Category extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%category}}';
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
            [['name_en', 'name_uz', 'name_ru'], 'required'],
            [['name_en', 'name_uz', 'name_ru', 'slug', 'image'], 'string', 'max' => 255],
            [['description_en', 'description_uz', 'description_ru'], 'string'],
            [['sort_order', 'status'], 'integer'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['sort_order'], 'default', 'value' => 0],
            ['slug', 'unique'],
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
            'name_en' => Yii::t('app', 'Name (EN)'),
            'name_uz' => Yii::t('app', 'Name (UZ)'),
            'name_ru' => Yii::t('app', 'Name (RU)'),
            'slug' => Yii::t('app', 'Slug'),
            'description_en' => Yii::t('app', 'Description (EN)'),
            'description_uz' => Yii::t('app', 'Description (UZ)'),
            'description_ru' => Yii::t('app', 'Description (RU)'),
            'image' => Yii::t('app', 'Image'),
            'sort_order' => Yii::t('app', 'Sort Order'),
            'status' => Yii::t('app', 'Status'),
            'created_at' => Yii::t('app', 'Created At'),
            'updated_at' => Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Products]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProducts()
    {
        return $this->hasMany(Product::class, ['category_id' => 'id']);
    }

    /**
     * Get active products
     */
    public function getActiveProducts()
    {
        return $this->hasMany(Product::class, ['category_id' => 'id'])
            ->where(['status' => Product::STATUS_ACTIVE])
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
     * Get active categories
     */
    public static function getActiveCategories()
    {
        return self::find()
            ->where(['status' => self::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
    }

    /**
     * Get categories for dropdown
     */
    public static function getCategoriesDropdown()
    {
        $categories = self::find()
            ->where(['status' => self::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
        
        return ArrayHelper::map($categories, 'id', function($model) {
            return $model->getName();
        });
    }

    /**
     * Upload image
     */
    public function upload()
    {
        if ($this->imageFile) {
            $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
            $path = Yii::getAlias('@frontend/web/uploads/categories/');
            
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
            return Yii::getAlias('@web/uploads/categories/' . $this->image);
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

        // Delete image
        if ($this->image) {
            $path = Yii::getAlias('@frontend/web/uploads/categories/' . $this->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        return true;
    }
}
