<?php
/** @var yii\web\View $this */
/** @var array $sliders */
/** @var array $promotions */
/** @var array $featuredProducts */
/** @var array $categories */
/** @var array $coffeeProducts */
/** @var array $dessertProducts */
/** @var array $juiceProducts */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Home');
$language = Yii::$app->language;
?>

<style>
        
    /* Section Titles */
    .section-title {
        text-align: center;
        margin: 0rem 0 2rem;
        position: relative;
    }
    
    .section-title h2 {
        font-size: 2.5rem;
        font-weight: bold;
        color: #94754fff;
        margin-bottom: 1rem;
    }
    
    .section-title p {
        color: #666;
        font-size: 1.1rem;
    }
    
    .section-title::after {
        content: '';
        display: block;
        width: 100px;
        height: 4px;
        background: var(--secondary-color);
        margin: 1rem auto;
        border-radius: 2px;
    }
    
    /* Product Cards */
    .product-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s;
        margin-bottom: 2rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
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
        background-color: #988d6eb9;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    
    
    .product-info i {
        color: var(--secondary-color);
    }
    
    .product-info:hover i {
        color: white;
    }
    
    .product-info h4 {
        font-weight: bold;
        color: #eed742ff;
    }
    
    .product-info p {
        color: #997777ff;
        margin: 0;
    }
    
    .product-info:hover p {
        color: rgba(255,255,255,0.9);
    }

    .product-title {
        font-size: 1.3rem;
        font-weight: bold;
        color: #eed742ff;
        margin-bottom: 0.5rem;
    }
    
    .product-description {
        color: #816060ff;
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
    
    .btn-view-all {
        display: inline-block;
        background: var(--secondary-color);
        color: var(--dark-color);
        padding: 15px 40px;
        border-radius: 30px;
        font-size: 1.1rem;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }
    
    .btn-view-all:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(111, 78, 55, 0.4);
    }
    
    /* Category Cards */
    .category-card {
        background: #988d6eb9;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s;
        margin-bottom: 2rem;
        cursor: pointer;
    }
    
    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        background: var(--primary-color);
        color: white;
    }
    
    .category-card i {
        font-size: 4rem;
        color: var(--secondary-color);
        margin-bottom: 1rem;
    }
    
    .category-card:hover i {
        color: white;
    }
    
    .category-card h4 {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: #eed742ff;
    }
    
    .category-card p {
        color: #b09e9eff;
        margin: 0;
    }
    
    .category-card:hover p {
        color: rgba(255,255,255,0.9);
    }
    
    /* Features Section */
    .features-section {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        margin: 4rem 0;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .feature-box {
        text-align: center;
        padding: 2rem;
    }
    
    .feature-box i {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .feature-box h5 {
        font-weight: bold;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    
    .feature-box p {
        color: #666;
        margin: 0;
    }
</style>


<!-- Categories -->
<div class="section-title">
    <h2><?= Yii::t('app', 'Our Categories') ?></h2>
    <p><?= Yii::t('app', 'Choose from our wide selection') ?></p>
</div>

<div class="row">
    <?php foreach ($categories as $category): ?>
        <div class="col-md-4">
            <a href="<?= Url::to(['product/category', 'slug' => $category->slug, 'language' => $language]) ?>" style="text-decoration: none;">
                <div class="category-card">
                    <i class="fas fa-<?= $category->slug == 'coffee' ? 'coffee' : ($category->slug == 'desserts' ? 'birthday-cake' : 'glass-whiskey') ?>"></i>
                    <h4><?= $category->getName() ?></h4>
                    <p><?= $category->getDescription() ?></p>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Featured Products -->
<?php if (!empty($featuredProducts)): ?>
    <div class="section-title">
        <h2><?= Yii::t('app', 'Featured Products') ?></h2>
        <p><?= Yii::t('app', 'Our most popular items') ?></p>
    </div>

    <div class="row">
        <?php foreach ($featuredProducts as $product): ?>
            <div class="col-md-3">
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product->image && file_exists(Yii::getAlias('@webroot/uploads/products/' . $product->image))): ?>
                            <img src="/uploads/products/<?= Html::encode($product->image) ?>" alt="<?= Html::encode($product->getName()) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-coffee"></i>
                        <?php endif; ?>
                        <?php if ($product->is_featured): ?>
                            <span class="product-badge featured"><?= Yii::t('app', 'Featured') ?></span>
                        <?php endif; ?>
                        <?php if ($product->hasDiscount()): ?>
                            <span class="product-badge" style="top: 50px;">-<?= $product->getDiscountPercentage() ?>%</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-title"><?= Html::encode($product->getName()) ?></div>
                        <div class="product-description"><?= Html::encode($product->getDescription()) ?></div>
                        <div class="product-price">
                            <?php if ($product->hasDiscount()): ?>
                                <span class="old-price"><?= Yii::$app->formatter->asCurrency($product->price, 'UZS') ?></span>
                            <?php endif; ?>
                            <?= Yii::$app->formatter->asCurrency($product->getFinalPrice(), 'UZS') ?>
                        </div>
                        <a href="<?= Url::to(['product/view', 'slug' => $product->slug, 'language' => $language]) ?>" class="btn-add-cart">
                            <i class="fas fa-eye"></i> <?= Yii::t('app', 'View Details') ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Coffee Products -->
<?php if (!empty($coffeeProducts)): ?>
    <div class="section-title">
        <h2><i class="fas fa-coffee"></i> <?= Yii::t('app', 'Coffee Selection') ?></h2>
        <p><?= Yii::t('app', 'Hot and cold coffee drinks') ?></p>
    </div>

    <div class="row">
        <?php foreach ($coffeeProducts as $product): ?>
            <div class="col-md-3">
                <div class="product-card">
                    <div class="product-image">
                        <?php if ($product->image && file_exists(Yii::getAlias('@webroot/uploads/products/' . $product->image))): ?>
                            <img src="/uploads/products/<?= Html::encode($product->image) ?>" alt="<?= Html::encode($product->getName()) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-coffee"></i>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-title"><?= Html::encode($product->getName()) ?></div>
                        <div class="product-description"><?= Html::encode($product->getDescription()) ?></div>
                        <div class="product-price">
                            <?= Yii::$app->formatter->asCurrency($product->getFinalPrice(), 'UZS') ?>
                        </div>
                        <a href="<?= Url::to(['product/view', 'slug' => $product->slug, 'language' => $language]) ?>" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> <?= Yii::t('app', 'Order Now') ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-3">
        <a href="<?= Url::to(['product/category', 'slug' => 'coffee', 'language' => $language]) ?>" class="btn-view-all">
            <?= Yii::t('app', 'View All Coffee') ?> <i class="fas fa-arrow-right"></i>
        </a>
    </div>
<?php endif; ?>

<!-- Features -->
<div class="features-section">
    <div class="row">
        <div class="col-md-3 feature-box">
            <i class="fas fa-truck"></i>
            <h5><?= Yii::t('app', 'Fast Delivery') ?></h5>
            <p><?= Yii::t('app', 'Quick delivery to your door') ?></p>
        </div>
        <div class="col-md-3 feature-box">
            <i class="fas fa-shield-alt"></i>
            <h5><?= Yii::t('app', 'Quality Guarantee') ?></h5>
            <p><?= Yii::t('app', 'Premium quality products') ?></p>
        </div>
        <div class="col-md-3 feature-box">
            <i class="fas fa-headset"></i>
            <h5><?= Yii::t('app', '24/7 Support') ?></h5>
            <p><?= Yii::t('app', 'Always here to help you') ?></p>
        </div>
        <div class="col-md-3 feature-box">
            <i class="fas fa-credit-card"></i>
            <h5><?= Yii::t('app', 'Secure Payment') ?></h5>
            <p><?= Yii::t('app', 'Safe and secure checkout') ?></p>
        </div>
    </div>
</div>