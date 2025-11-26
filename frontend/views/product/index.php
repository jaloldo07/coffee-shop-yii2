<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $categories */
/** @var string|null $selectedCategory */
/** @var string|null $sort */
/** @var float|null $min_price */
/** @var float|null $max_price */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;

$this->title = Yii::t('app', 'Menu');
$language = Yii::$app->language;
?>

<style>
    .menu-header {
        background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
        color: white;
        padding: 60px 0;
        text-align: center;
        border-radius: 20px;
        margin-bottom: 3rem;
    }

    .menu-header h1 {
        font-size: 3rem;
        font-weight: bold;
    }

    .filter-section {
        background: #988d6eb9;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
        transition: all 0.3s;
    }

    .filter-section h4 {
        color: #eed742ff;
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .category-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 1.5rem;
    }

    .category-btn {
        padding: 10px 20px;
        border: 2px solid var(--light-color);
        background: white;
        border-radius: 25px;
        color: var(--dark-color);
        text-decoration: none;
        transition: all 0.3s;
        font-weight: 500;
    }

    .category-btn:hover,
    .category-btn.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .sort-select {
        border-radius: 10px;
        border: 2px solid var(--light-color);
        padding: 10px 15px;
    }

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

    .sort-select {
        border-radius: 10px;
        border: 2px solid var(--light-color);
        padding: 10px 15px;
        background: white;
        color: var(--dark-color);
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236f4e37' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        padding-right: 40px;
    }

    .sort-select:hover {
        border-color: var(--primary-color);
        box-shadow: 0 2px 10px rgba(111, 78, 55, 0.2);
    }

    .sort-select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(111, 78, 55, 0.1);
    }
</style>

<!-- Filters -->
<div class="filter-section">
    <div class="row">
        <div class="col-md-8">
            <h4><?= Yii::t('app', 'Categories') ?></h4>
            <div class="category-filter">
                <a href="#" onclick="filterCategory('all'); return false;"
                    class="category-btn active" data-category="all">
                    <i class="fas fa-th"></i> <?= Yii::t('app', 'All') ?>
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="#" onclick="filterCategory('<?= $category->slug ?>'); return false;"
                        class="category-btn" data-category="<?= $category->slug ?>">
                        <i class="fas fa-<?= $category->slug == 'coffee' ? 'coffee' : ($category->slug == 'desserts' ? 'birthday-cake' : 'glass-whiskey') ?>"></i>
                        <?= Html::encode($category->getName()) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-4">
            <h4><?= Yii::t('app', 'Sort By') ?></h4>
            <select class="form-select sort-select" onchange="window.location.href=this.value">
                <option value="<?= Url::current(['sort' => null]) ?>" <?= !$sort ? 'selected' : '' ?>>
                    <?= Yii::t('app', 'Default') ?>
                </option>
                <option value="<?= Url::current(['sort' => 'price_asc']) ?>" <?= $sort == 'price_asc' ? 'selected' : '' ?>>
                    <?= Yii::t('app', 'Price: Low to High') ?>
                </option>
                <option value="<?= Url::current(['sort' => 'price_desc']) ?>" <?= $sort == 'price_desc' ? 'selected' : '' ?>>
                    <?= Yii::t('app', 'Price: High to Low') ?>
                </option>
                <option value="<?= Url::current(['sort' => 'popular']) ?>" <?= $sort == 'popular' ? 'selected' : '' ?>>
                    <?= Yii::t('app', 'Most Popular') ?>
                </option>
                <option value="<?= Url::current(['sort' => 'newest']) ?>" <?= $sort == 'newest' ? 'selected' : '' ?>>
                    <?= Yii::t('app', 'Newest') ?>
                </option>
            </select>
        </div>
    </div>
</div>

<!-- Products Grid -->
<?= ListView::widget([
    'dataProvider' => $dataProvider,
    'itemView' => '_product_item',
    'layout' => "{items}\n<div class='text-center mt-4'>{pager}</div>",
    'itemOptions' => ['class' => 'col-md-3 mb-4'],
    'options' => ['class' => 'row'],
    'emptyText' => '<div class="alert alert-info text-center"><i class="fas fa-info-circle"></i> ' . Yii::t('app', 'No products found.') . '</div>',
]) ?>