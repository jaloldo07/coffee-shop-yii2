<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * ProductGallery model
 *
 * @property integer $id
 * @property integer $product_id
 * @property string $image
 * @property integer $sort_order
 * @property integer $created_at
 *
 * @property Product $product
 */
class ProductGallery extends ActiveRecord
{
    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%product_gallery}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['product_id'], 'required'],
            [['product_id', 'sort_order', 'created_at'], 'integer'],
            [['image'], 'string', 'max' => 255],
            [['sort_order'], 'default', 'value' => 0],
            [['created_at'], 'default', 'value' => time()],
            [['imageFile'], 'file', 'extensions' => 'png, jpg, jpeg, gif, webp', 'maxSize' => 1024 * 1024 * 2],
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
            'image' => Yii::t('app', 'Image'),
            'sort_order' => Yii::t('app', 'Sort Order'),
            'created_at' => Yii::t('app', 'Created At'),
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
     * Upload image
     */
    public function upload()
    {
        if ($this->imageFile) {
            $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
            $path = Yii::getAlias('@frontend/web/uploads/products/gallery/');
            
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
            
            if ($this->imageFile->saveAs($path . $filename)) {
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
            return Yii::getAlias('@web/uploads/products/gallery/' . $this->image);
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

        // Delete image file
        if ($this->image) {
            $path = Yii::getAlias('@frontend/web/uploads/products/gallery/' . $this->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        return true;
    }
}
