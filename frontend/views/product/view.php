<?php

/** @var yii\web\View $this */
/** @var common\models\Product $model */
/** @var array $relatedProducts */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $model->getName();
$language = Yii::$app->language;
?>

<style>
    .product-detail-section {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        margin-bottom: 3rem;
    }

    .product-main-image {
        height: 500px;
        background: linear-gradient(135deg, var(--light-color), #e0e0e0);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }

    .product-main-image i {
        font-size: 10rem;
        color: var(--primary-color);
        opacity: 0.3;
    }

    .product-detail-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--dark-color);
        margin-bottom: 1rem;
    }

    .product-detail-price {
        font-size: 2rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 2rem;
    }

    .product-detail-price .old-price {
        text-decoration: line-through;
        color: #999;
        font-size: 1.5rem;
        margin-right: 15px;
    }

    .discount-badge {
        background: var(--accent-color);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: bold;
        display: inline-block;
        margin-left: 15px;
    }

    .size-selector {
        margin-bottom: 2rem;
    }

    .size-selector h5 {
        font-weight: bold;
        margin-bottom: 1rem;
    }

    .size-option {
        display: inline-block;
        padding: 15px 25px;
        border: 2px solid var(--light-color);
        border-radius: 10px;
        margin-right: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .size-option:hover,
    .size-option.active {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 2rem;
    }

    .quantity-selector h5 {
        font-weight: bold;
        margin: 0;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: 2px solid var(--primary-color);
        background: white;
        color: var(--primary-color);
        font-size: 1.2rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
    }

    .qty-input {
        width: 80px;
        text-align: center;
        border: 2px solid var(--light-color);
        border-radius: 10px;
        padding: 10px;
        font-size: 1.2rem;
        font-weight: bold;
    }

    .btn-add-to-cart {
        background: var(--primary-color);
        color: white;
        padding: 20px 60px;
        border: none;
        border-radius: 15px;
        font-size: 1.3rem;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-add-to-cart:hover {
        background: var(--dark-color);
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .product-tabs {
        margin-top: 3rem;
    }

    .tab-content {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        margin-top: 1rem;
    }

    .related-products h3 {
        text-align: center;
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 2rem;
    }

    /* Product Cards for Related Products */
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
        background: #988d6eb9;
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
</style>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index', 'language' => $language]) ?>"><?= Yii::t('app', 'Home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= Url::to(['product/index', 'language' => $language]) ?>"><?= Yii::t('app', 'Menu') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= Url::to(['product/category', 'slug' => $model->category->slug, 'language' => $language]) ?>"><?= $model->category->getName() ?></a></li>
        <li class="breadcrumb-item active"><?= Html::encode($model->getName()) ?></li>
    </ol>
</nav>

<!-- Product Detail -->
<div class="product-detail-section">
    <div class="row">
        <!-- Image -->
        <div class="col-md-6">
            

            <!-- Info -->
            <div class="col-md-6">
                <h1 class="product-detail-title"><?= Html::encode($model->getName()) ?></h1>

                <p class="text-muted"><?= Html::encode($model->getDescription()) ?></p>

                <div class="product-detail-price">
                    <?php if ($model->hasDiscount()): ?>
                        <span class="old-price"><?= Yii::$app->formatter->asCurrency($model->price, 'UZS') ?></span>
                    <?php endif; ?>
                    <span id="product-price"><?= Yii::$app->formatter->asCurrency($model->getFinalPrice(), 'UZS') ?></span>
                    <?php if ($model->hasDiscount()): ?>
                        <span class="discount-badge">-<?= $model->getDiscountPercentage() ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <!-- Sizes -->
                <?php if (!empty($model->sizes)): ?>
                    <div class="size-selector">
                        <h5><?= Yii::t('app', 'Select Size') ?>:</h5>
                        <?php foreach ($model->sizes as $size): ?>
                            <div class="size-option"
                                data-size-id="<?= $size->id ?>"
                                data-price="<?= $size->price ?>"
                                onclick="selectSize(this)">
                                <strong><?= $size->getSizeName() ?></strong><br>
                                <small><?= Yii::$app->formatter->asCurrency($size->price, 'UZS') ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" id="selected-size" value="">
                <?php endif; ?>

                <!-- Quantity -->
                <div class="quantity-selector">
                    <h5><?= Yii::t('app', 'Quantity') ?>:</h5>
                    <button class="qty-btn" onclick="changeQty(-1)">-</button>
                    <input type="number" class="qty-input" id="quantity" value="1" min="1" max="99">
                    <button class="qty-btn" onclick="changeQty(1)">+</button>
                </div>

                <!-- Add to Cart -->
                <button class="btn-add-to-cart" onclick="addToCart()">
                    <i class="fas fa-shopping-cart"></i> <?= Yii::t('app', 'Add to Cart') ?>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="product-tabs">
        <ul class="nav nav-tabs nav-fill" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#description"><?= Yii::t('app', 'Description') ?></a>
            </li>
            <?php if ($model->getNutritionInfo()): ?>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#nutrition"><?= Yii::t('app', 'Nutrition Info') ?></a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="description">
                <p><?= nl2br(Html::encode($model->getDescription())) ?></p>
            </div>
            <?php if ($model->getNutritionInfo()): ?>
                <div class="tab-pane fade" id="nutrition">
                    <p><?= nl2br(Html::encode($model->getNutritionInfo())) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="related-products mt-5">
            <h3><?= Yii::t('app', 'You May Also Like') ?></h3>
            <div class="row">
                <?php foreach ($relatedProducts as $product): ?>
                    <div class="col-md-3">
                        <?= $this->render('_product_item', ['model' => $product]) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <script>
        let selectedSize = null;
        let basePrice = <?= $model->getFinalPrice() ?>;

        function selectSize(element) {
            document.querySelectorAll('.size-option').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
            selectedSize = element.dataset.sizeId;
            const price = parseFloat(element.dataset.price);
            document.getElementById('product-price').textContent = price.toLocaleString('uz-UZ') + ' so\'m';
            document.getElementById('selected-size').value = selectedSize;
        }

        function changeQty(delta) {
            const input = document.getElementById('quantity');
            let value = parseInt(input.value) + delta;
            if (value < 1) value = 1;
            if (value > 99) value = 99;
            input.value = value;
        }

        function addToCart() {
            const quantity = document.getElementById('quantity').value;
            const sizeId = document.getElementById('selected-size')?.value || null;

            <?php if (!empty($model->sizes)): ?>
                if (!sizeId) {
                    alert('<?= Yii::t('app', 'Please select a size') ?>');
                    return;
                }
            <?php endif; ?>

            fetch('<?= Url::to(['cart/add', 'language' => $language]) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
                    },
                    body: 'product_id=<?= $model->id ?>&product_size_id=' + (sizeId || '') + '&quantity=' + quantity
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('<?= Yii::t('app', 'Product added to cart!') ?>');
                        // Update cart badge
                        location.reload();
                    } else {
                        alert(data.message);
                    }
                });
        }
    </script>