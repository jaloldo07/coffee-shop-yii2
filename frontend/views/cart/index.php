<?php

/** @var yii\web\View $this */
/** @var array $items */
/** @var float $subtotal */
/** @var float $deliveryFee */
/** @var float $total */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Shopping Cart');
$language = Yii::$app->language;
?>

<style>
    
    .cart-table {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .cart-item {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        border-bottom: 2px solid var(--light-color);
        transition: all 0.3s;
    }
    
    .cart-item:hover {
        background: var(--light-color);
    }
    
    .cart-item:last-child {
        border-bottom: none;
    }
    
    .cart-item-image {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--light-color), #e0e0e0);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
    }
    
    .cart-item-image i {
        font-size: 2.5rem;
        color: var(--primary-color);
        opacity: 0.5;
    }
    
    .cart-item-details {
        flex-grow: 1;
    }
    
    .cart-item-details h5 {
        font-weight: bold;
        color: var(--dark-color);
        margin-bottom: 0.5rem;
    }
    
    .cart-item-details .text-muted {
        font-size: 0.9rem;
    }
    
    .cart-item-price {
        font-size: 1.3rem;
        font-weight: bold;
        color: var(--primary-color);
        margin: 0 2rem;
    }
    
    .cart-item-quantity {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .qty-btn {
        width: 35px;
        height: 35px;
        border: 2px solid var(--primary-color);
        background: white;
        color: var(--primary-color);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
        font-weight: bold;
    }
    
    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
    }
    
    .qty-display {
        width: 50px;
        text-align: center;
        font-weight: bold;
        font-size: 1.1rem;
    }
    
    .btn-remove {
        background: var(--accent-color);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-remove:hover {
        background: #dc3545;
        transform: scale(1.05);
    }
    
    .cart-summary {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 100px;
    }
    
    .cart-summary h4 .btn-checkout {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--light-color);
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        font-size: 1.1rem;
    }
    
    .summary-row.total {
        border-top: 2px solid var(--primary-color);
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-top: 1rem;
    }
    
    .btn-checkout {
        width: 100%;
        background: var(--primary-color);
        color: white;
        padding: 18px;
        border: none;
        border-radius: 12px;
        font-size: 1.2rem;
        font-weight: bold;
        margin-top: 1.5rem;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .btn-checkout:hover {
        background: var(--dark-color);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    
    .empty-cart {
        text-align: center;
        padding: 5rem 2rem;
        background: white;
        border-radius: 15px;
    }
    
    .empty-cart i {
        font-size: 5rem;
        color: var(--primary-color);
        opacity: 0.3;
        margin-bottom: 2rem;
    }
    
    .empty-cart h3 {
        color: var(--dark-color);
        margin-bottom: 1rem;
    }
    
    .btn-continue {
        background: var(--secondary-color);
        color: var(--dark-color);
        padding: 15px 40px;
        border: none;
        border-radius: 25px;
        font-weight: bold;
        transition: all 0.3s;
        display: inline-block;
        margin-top: 1rem;
        text-decoration: none;
    }
    
    .btn-continue:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }
</style>


<?php if (empty($items)): ?>
    <!-- Empty Cart -->
    <div class="empty-cart">
        <i class="fas fa-shopping-cart"></i>
        <h3><?= Yii::t('app', 'Your cart is empty') ?></h3>
        <p class="text-muted"><?= Yii::t('app', 'Start adding some delicious items!') ?></p>
        <a href="<?= Url::to(['product/index', 'language' => $language]) ?>" class="btn-continue">
            <?= Yii::t('app', 'Continue Shopping') ?>
        </a>
    </div>
<?php else: ?>
    <div class="row">
        <!-- Cart Items -->
        <div class="col-md-8">
            <div class="cart-table">
                <h4 class="mb-4"><?= Yii::t('app', 'Cart Items') ?> (<?= count($items) ?>)</h4>
                
                <?php foreach ($items as $item): ?>
                    <div class="cart-item" data-cart-id="<?= $item->id ?>">
                        <div class="cart-item-image">
                            <i class="fas fa-coffee"></i>
                        </div>
                        
                        <div class="cart-item-details">
                            <h5><?= Html::encode($item->product->getName()) ?></h5>
                            <?php if ($item->productSize): ?>
                                <p class="text-muted">
                                    <i class="fas fa-ruler"></i> <?= Html::encode($item->productSize->getSizeName()) ?>
                                </p>
                            <?php endif; ?>
                            <p class="text-muted">
                                <?= Yii::$app->formatter->asCurrency($item->price, 'UZS') ?> × <?= $item->quantity ?>
                            </p>
                        </div>
                        
                        <div class="cart-item-price">
                            <span class="item-subtotal"><?= Yii::$app->formatter->asCurrency($item->getSubtotal(), 'UZS') ?></span>
                        </div>
                        
                        <div class="cart-item-quantity">
                            <button class="qty-btn" onclick="updateQuantity(<?= $item->id ?>, -1)">-</button>
                            <span class="qty-display"><?= $item->quantity ?></span>
                            <button class="qty-btn" onclick="updateQuantity(<?= $item->id ?>, 1)">+</button>
                        </div>
                        
                        <button class="btn-remove" onclick="removeItem(<?= $item->id ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <a href="<?= Url::to(['product/index', 'language' => $language]) ?>" class="btn btn-continue">
                <i class="fas fa-arrow-left"></i> <?= Yii::t('app', 'Continue Shopping') ?>
            </a>
        </div>
        
        <!-- Cart Summary -->
        <div class="col-md-4">
            <div class="cart-summary">
                <h4><?= Yii::t('app', 'Order Summary') ?></h4>
                
                <div class="summary-row">
                    <span><?= Yii::t('app', 'Subtotal') ?>:</span>
                    <span id="subtotal"><?= Yii::$app->formatter->asCurrency($subtotal, 'UZS') ?></span>
                </div>
                
                <div class="summary-row">
                    <span><?= Yii::t('app', 'Delivery Fee') ?>:</span>
                    <span id="delivery-fee"><?= Yii::$app->formatter->asCurrency($deliveryFee, 'UZS') ?></span>
                </div>
                
                <div class="summary-row total">
                    <span><?= Yii::t('app', 'Total') ?>:</span>
                    <span id="total"><?= Yii::$app->formatter->asCurrency($total, 'UZS') ?></span>
                </div>
                
                <a href="<?= Url::to(['order/checkout', 'language' => $language]) ?>" class="btn-checkout">
                    <?= Yii::t('app', 'Proceed to Checkout') ?>
                </a>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt"></i> <?= Yii::t('app', 'Secure checkout') ?>
                    </small>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
function updateQuantity(cartId, delta) {
    const cartItem = document.querySelector(`[data-cart-id="${cartId}"]`);
    const qtyDisplay = cartItem.querySelector('.qty-display');
    let quantity = parseInt(qtyDisplay.textContent) + delta;
    
    if (quantity < 1) quantity = 1;
    
    fetch('<?= Url::to(['cart/update', 'language' => $language]) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
        },
        body: `id=${cartId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            qtyDisplay.textContent = quantity;
            location.reload(); // Refresh to update totals
        } else {
            alert(data.message);
        }
    });
}

function removeItem(cartId) {
    if (!confirm('<?= Yii::t('app', 'Remove this item from cart?') ?>')) return;
    
    fetch('<?= Url::to(['cart/remove', 'language' => $language]) ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-Token': '<?= Yii::$app->request->csrfToken ?>'
        },
        body: `id=${cartId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}
</script>
