<?php

/** @var common\models\Product $model */

use yii\helpers\Html;
use yii\helpers\Url;

$language = Yii::$app->language;
?>

<div class="product-card" data-category="<?= $model->category->slug ?>">
    <div class="product-image">
        <?php if ($model->image && file_exists(Yii::getAlias('@webroot/uploads/products/' . $model->image))): ?>
            <img src="/uploads/products/<?= Html::encode($model->image) ?>" alt="<?= Html::encode($model->getName()) ?>" style="width: 100%; height: 100%; object-fit: cover;">
        <?php else: ?>
            <i class="fas fa-coffee"></i>
        <?php endif; ?>
    </div>
    <div class="product-info">
        <div class="product-title"><?= Html::encode($model->getName()) ?></div>
        <div class="product-description"><?= Html::encode($model->getDescription()) ?></div>
        <div class="product-price">
            <?php if ($model->hasDiscount()): ?>
                <span class="old-price"><?= Yii::$app->formatter->asCurrency($model->price, 'UZS') ?></span>
            <?php endif; ?>
            <?= Yii::$app->formatter->asCurrency($model->getFinalPrice(), 'UZS') ?>
        </div>
        <a href="<?= Url::to(['product/view', 'slug' => $model->slug, 'language' => $language]) ?>" class="btn-add-cart">
            <i class="fas fa-eye"></i> <?= Yii::t('app', 'View Details') ?>
        </a>
    </div>
</div>


<script>
    function filterCategory(cat) {
        // Barcha tugmalardan active olib tashlash
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Bosilgan tugmaga active qo'shish
        document.querySelector(`[data-category="${cat}"]`).classList.add('active');

        // Mahsulotlarni filter qilish
        document.querySelectorAll('.product-card').forEach(card => {
            if (cat === 'all' || card.dataset.category === cat) {
                card.closest('.col-md-3').style.display = 'block';
            } else {
                card.closest('.col-md-3').style.display = 'none';
            }
        });
    }
</script>