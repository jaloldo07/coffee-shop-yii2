<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var common\models\Category $category */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;

$this->title = $category->getName();
$language = Yii::$app->language;
?>

<style>

    /* Product Cards */
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s;
        margin-bottom: 2rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .product-image {
        height: 250px;
        background: linear-gradient(135deg, var(--light-color), #e0e0e0);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .product-image i {
        font-size: 5rem;
        color: var(--primary-color);
        opacity: 0.3;
    }

    .product-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: var(--accent-color);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .product-badge.featured {
        background: var(--secondary-color);
        color: var(--dark-color);
    }

    .product-info {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .product-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }

    .product-description {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }

    .product-price {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .product-price .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 1.1rem;
        margin-right: 10px;
    }

    .btn-add-cart {
        width: 100%;
        background: var(--primary-color);
        color: white;
        padding: 12px;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-add-cart:hover {
        background: var(--dark-color);
        color: white;
        transform: scale(1.05);
    }

    .btn-back {
        display: inline-block;
        background: var(--secondary-color);
        color: var(--dark-color);
        padding: 15px 40px;
        border-radius: 30px;
        font-size: 1.1rem;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }
</style>

<!-- Header -->
<div class="category-header">
    <h1>
        <i class="fas fa-<?= $category->slug == 'coffee' ? 'coffee' : ($category->slug == 'desserts' ? 'birthday-cake' : 'glass-whiskey') ?>"></i>
        <?= Html::encode($this->title) ?>
    </h1>
    <p><?= Html::encode($category->getDescription()) ?></p>
</div>

<!-- Products Grid -->
<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_product_item',
    'layout' => "{items}\n<div class='text-center mt-4'>{pager}</div>",
    'itemOptions' => ['class' => 'col-md-3 mb-4'],
    'options' => ['class' => 'row'],
    'emptyText' => '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> ' . Yii::t('app', 'No products found in this category.') . '</div>',
]) ?>

<div class="text-center mt-4">
    <a href="<?= Url::to(['product/index', 'language' => $language]) ?>" class="btn btn-back btn-lg">
        <i class="fas fa-arrow-left"></i> <?= Yii::t('app', 'Back to All Products') ?>
    </a>
</div>