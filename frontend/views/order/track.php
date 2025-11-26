<?php

/** @var yii\web\View $this */
/** @var common\models\Order|null $order */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = Yii::t('app', 'Track Your Order');
$language = Yii::$app->language;
?>

<style>
    .track-header {
        background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
        color: white;
        padding: 60px 0;
        text-align: center;
        border-radius: 20px;
        margin-bottom: 3rem;
    }
    
    .track-header h1 {
        font-size: 3rem;
        font-weight: bold;
    }
    
    .track-form {
        background: white;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 0 auto 3rem;
    }
    
    .track-form h4 {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1.5rem;
        text-align: center;
    }
    
    .btn-track-order {
        width: 100%;
        background: var(--primary-color);
        color: white;
        padding: 15px;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: bold;
        transition: all 0.3s;
    }
    
    .btn-track-order:hover {
        background: var(--dark-color);
        transform: translateY(-3px);
    }
    
    .order-status-container {
        background: white;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .order-info-card {
        background: var(--light-color);
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    
    .order-info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        border-bottom: 1px solid #ddd;
    }
    
    .order-info-row:last-child {
        border-bottom: none;
    }
    
    .status-timeline {
        position: relative;
        padding: 2rem 0;
    }
    
    .status-step {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .status-step:last-child {
        margin-bottom: 0;
    }
    
    .status-step::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 60px;
        width: 3px;
        height: 100%;
        background: #e0e0e0;
    }
    
    .status-step:last-child::before {
        display: none;
    }
    
    .status-step.active::before {
        background: var(--primary-color);
    }
    
    .status-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    .status-step.active .status-icon {
        background: var(--primary-color);
        color: white;
    }
    
    .status-step.completed .status-icon {
        background: var(--secondary-color);
        color: var(--dark-color);
    }
    
    .status-icon i {
        font-size: 1.5rem;
    }
    
    .status-content h5 {
        margin-bottom: 0.3rem;
        font-weight: bold;
        color: var(--dark-color);
    }
    
    .status-content p {
        margin: 0;
        color: #666;
    }
    
    .status-step.active .status-content h5 {
        color: var(--primary-color);
    }
    
    .order-items {
        margin-top: 2rem;
    }
    
    .order-items h5 {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1rem;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem;
        background: var(--light-color);
        border-radius: 10px;
        margin-bottom: 0.5rem;
    }
</style>

<!-- Header -->
<div class="track-header">
    <h1><i class="fas fa-map-marker-alt"></i> <?= Html::encode($this->title) ?></h1>
    <p><?= Yii::t('app', 'Enter your order details to track') ?></p>
</div>

<?php if (!$order): ?>
    <!-- Track Form -->
    <div class="track-form">
        <h4><?= Yii::t('app', 'Enter Order Details') ?></h4>
        
        <?php $form = ActiveForm::begin(['method' => 'post']); ?>
        
        <div class="mb-3">
            <label class="form-label"><?= Yii::t('app', 'Order Number') ?> *</label>
            <input type="text" name="order_number" class="form-control" 
                   placeholder="ORD-20250101-ABC123" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label"><?= Yii::t('app', 'Phone Number') ?> *</label>
            <input type="text" name="phone" class="form-control" 
                   placeholder="+998 90 123 45 67" required>
        </div>
        
        <button type="submit" class="btn-track-order">
            <i class="fas fa-search"></i> <?= Yii::t('app', 'Track Order') ?>
        </button>
        
        <?php ActiveForm::end(); ?>
    </div>
<?php else: ?>
    <!-- Order Status -->
    <div class="order-status-container">
        <div class="text-center mb-4">
            <h2><?= Yii::t('app', 'Order') ?> #<?= Html::encode($order->order_number) ?></h2>
            <span class="badge <?= $order->getStatusBadgeClass() ?> px-4 py-2" style="font-size: 1.1rem;">
                <?= $order->getStatusLabel() ?>
            </span>
        </div>
        
        <!-- Order Info -->
        <div class="order-info-card">
            <div class="order-info-row">
                <span><i class="fas fa-user"></i> <?= Yii::t('app', 'Customer') ?>:</span>
                <strong><?= Html::encode($order->customer_name) ?></strong>
            </div>
            <div class="order-info-row">
                <span><i class="fas fa-phone"></i> <?= Yii::t('app', 'Phone') ?>:</span>
                <strong><?= Html::encode($order->customer_phone) ?></strong>
            </div>
            <div class="order-info-row">
                <span><i class="fas fa-map-marker-alt"></i> <?= Yii::t('app', 'Delivery Address') ?>:</span>
                <strong><?= Html::encode($order->delivery_address) ?></strong>
            </div>
            <div class="order-info-row">
                <span><i class="fas fa-credit-card"></i> <?= Yii::t('app', 'Payment') ?>:</span>
                <strong><?= $order->getPaymentMethodLabel() ?></strong>
            </div>
            <div class="order-info-row">
                <span><i class="fas fa-dollar-sign"></i> <?= Yii::t('app', 'Total') ?>:</span>
                <strong><?= Yii::$app->formatter->asCurrency($order->total_amount, 'UZS') ?></strong>
            </div>
        </div>
        
        <!-- Status Timeline -->
        <div class="status-timeline">
            <div class="status-step <?= in_array($order->status, ['pending', 'accepted', 'preparing', 'on_way', 'delivered']) ? 'completed' : '' ?>">
                <div class="status-icon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="status-content">
                    <h5><?= Yii::t('app', 'Order Placed') ?></h5>
                    <p><?= Yii::$app->formatter->asDatetime($order->created_at) ?></p>
                </div>
            </div>
            
            <div class="status-step <?= in_array($order->status, ['accepted', 'preparing', 'on_way', 'delivered']) ? 'completed' : '' ?> <?= $order->status == 'accepted' ? 'active' : '' ?>">
                <div class="status-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="status-content">
                    <h5><?= Yii::t('app', 'Order Accepted') ?></h5>
                    <p><?= Yii::t('app', 'Your order has been confirmed') ?></p>
                </div>
            </div>
            
            <div class="status-step <?= in_array($order->status, ['preparing', 'on_way', 'delivered']) ? 'completed' : '' ?> <?= $order->status == 'preparing' ? 'active' : '' ?>">
                <div class="status-icon">
                    <i class="fas fa-blender"></i>
                </div>
                <div class="status-content">
                    <h5><?= Yii::t('app', 'Preparing') ?></h5>
                    <p><?= Yii::t('app', 'Your order is being prepared') ?></p>
                </div>
            </div>
            
            <div class="status-step <?= in_array($order->status, ['on_way', 'delivered']) ? 'completed' : '' ?> <?= $order->status == 'on_way' ? 'active' : '' ?>">
                <div class="status-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div class="status-content">
                    <h5><?= Yii::t('app', 'On the Way') ?></h5>
                    <p><?= Yii::t('app', 'Delivery in progress') ?></p>
                </div>
            </div>
            
            <div class="status-step <?= $order->status == 'delivered' ? 'completed active' : '' ?>">
                <div class="status-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="status-content">
                    <h5><?= Yii::t('app', 'Delivered') ?></h5>
                    <p><?= Yii::t('app', 'Order completed') ?></p>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="order-items">
            <h5><?= Yii::t('app', 'Order Items') ?></h5>
            <?php foreach ($order->items as $item): ?>
                <div class="order-item">
                    <div>
                        <strong><?= Html::encode($item->product_name) ?></strong>
                        <?php if ($item->product_size_name): ?>
                            <br><small class="text-muted"><?= Html::encode($item->product_size_name) ?></small>
                        <?php endif; ?>
                        <br><small>× <?= $item->quantity ?></small>
                    </div>
                    <strong><?= Yii::$app->formatter->asCurrency($item->subtotal, 'UZS') ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?= Url::to(['order/track', 'language' => $language]) ?>" class="btn btn-outline-primary">
                <i class="fas fa-search"></i> <?= Yii::t('app', 'Track Another Order') ?>
            </a>
        </div>
    </div>
<?php endif; ?>
