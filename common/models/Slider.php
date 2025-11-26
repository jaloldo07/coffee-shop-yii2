<?php

namespace common\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * Slider model
 *
 * @property integer $id
 * @property string $title_en
 * @property string $title_uz
 * @property string $title_ru
 * @property string $subtitle_en
 * @property string $subtitle_uz
 * @property string $subtitle_ru
 * @property string $image
 * @property string $button_text_en
 * @property string $button_text_uz
 * @property string $button_text_ru
 * @property string $button_link
 * @property integer $sort_order
 * @property integer $status
 * @property integer $created_at
 * @property integer $updated_at
 */
class Slider extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%slider}}';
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
            [['title_en', 'title_uz', 'title_ru'], 'required'],
            [['title_en', 'title_uz', 'title_ru', 'subtitle_en', 'subtitle_uz', 'subtitle_ru'], 'string', 'max' => 255],
            [['button_text_en', 'button_text_uz', 'button_text_ru', 'button_link', 'image'], 'string', 'max' => 255],
            [['sort_order', 'status'], 'integer'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['sort_order'], 'default', 'value' => 0],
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
            'subtitle_en' => Yii::t('app', 'Subtitle (EN)'),
            'subtitle_uz' => Yii::t('app', 'Subtitle (UZ)'),
            'subtitle_ru' => Yii::t('app', 'Subtitle (RU)'),
            'image' => Yii::t('app', 'Image'),
            'button_text_en' => Yii::t('app', 'Button Text (EN)'),
            'button_text_uz' => Yii::t('app', 'Button Text (UZ)'),
            'button_text_ru' => Yii::t('app', 'Button Text (RU)'),
            'button_link' => Yii::t('app', 'Button Link'),
            'sort_order' => Yii::t('app', 'Sort Order'),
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
     * Get localized subtitle
     */
    public function getSubtitle()
    {
        $lang = Yii::$app->language;
        $attribute = 'subtitle_' . $lang;
        return $this->$attribute ?? $this->subtitle_en;
    }

    /**
     * Get localized button text
     */
    public function getButtonText()
    {
        $lang = Yii::$app->language;
        $attribute = 'button_text_' . $lang;
        return $this->$attribute ?? $this->button_text_en;
    }

    /**
     * Get active sliders
     */
    public static function getActiveSliders()
    {
        return self::find()
            ->where(['status' => self::STATUS_ACTIVE])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
    }

    /**
     * Upload image
     */
    public function upload()
    {
        if ($this->imageFile) {
            $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
            $path = Yii::getAlias('@frontend/web/uploads/sliders/');
            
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
            return Yii::getAlias('@web/uploads/sliders/' . $this->image);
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
            $path = Yii::getAlias('@frontend/web/uploads/sliders/' . $this->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        return true;
    }
}
