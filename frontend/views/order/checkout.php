<?php

/** @var yii\web\View $this */
/** @var common\models\Order $model */
/** @var array $cartItems */
/** @var float $subtotal */
/** @var float $deliveryFee */
/** @var float $minOrderAmount */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Checkout');
$language = Yii::$app->language;
?>

<style>
    .checkout-header {
        background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
        color: white;
        padding: 60px 0;
        text-align: center;
        border-radius: 20px;
        margin-bottom: 3rem;
    }
    
    .checkout-header h1 {
        font-size: 3rem;
        font-weight: bold;
    }
    
    .checkout-steps {
        display: flex;
        justify-content: center;
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .step {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #999;
    }
    
    .step.active {
        color: var(--primary-color);
        font-weight: bold;
    }
    
    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e0e0e0;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    
    .step.active .step-number {
        background: var(--primary-color);
    }
    
    .checkout-form {
        background: white;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .checkout-form h4 {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--light-color);
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid var(--light-color);
        padding: 12px 20px;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.25);
    }
    
    .payment-method {
        display: flex;
        gap: 15px;
        margin-top: 1rem;
    }
    
    .payment-option {
        flex: 1;
        padding: 1.5rem;
        border: 3px solid var(--light-color);
        border-radius: 15px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .payment-option:hover {
        border-color: var(--primary-color);
        background: var(--light-color);
    }
    
    .payment-option.selected {
        border-color: var(--primary-color);
        background: var(--primary-color);
        color: white;
    }
    
    .payment-option i {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .order-summary {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        position: sticky;
        top: 100px;
    }
    
    .order-summary h4 {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--light-color);
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid var(--light-color);
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        font-size: 1.1rem;
    }
    
    .summary-row.total {
        border-top: 2px solid var(--primary-color);
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-top: 1rem;
        padding-top: 1rem;
    }
    
    .btn-place-order {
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
    }
    
    .btn-place-order:hover {
        background: var(--dark-color);
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
</style>

<!-- Header -->
<div class="checkout-header">
    <h1><i class="fas fa-shopping-bag"></i> <?= Html::encode($this->title) ?></h1>
    <p><?= Yii::t('app', 'Complete your order') ?></p>
</div>

<!-- Steps -->
<div class="checkout-steps">
    <div class="step">
        <div class="step-number">1</div>
        <span><?= Yii::t('app', 'Cart') ?></span>
    </div>
    <div class="step active">
        <div class="step-number">2</div>
        <span><?= Yii::t('app', 'Checkout') ?></span>
    </div>
    <div class="step">
        <div class="step-number">3</div>
        <span><?= Yii::t('app', 'Complete') ?></span>
    </div>
</div>

<div class="row">
    <!-- Checkout Form -->
    <div class="col-md-7">
        <div class="checkout-form">
            <?php $form = ActiveForm::begin(['id' => 'checkout-form']); ?>
            
            <!-- Customer Info -->
            <h4><i class="fas fa-user"></i> <?= Yii::t('app', 'Customer Information') ?></h4>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'customer_name')->textInput([
                        'placeholder' => Yii::t('app', 'Full Name'),
                        'class' => 'form-control'
                    ])->label(Yii::t('app', 'Full Name') . ' *') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'customer_phone')->textInput([
                        'placeholder' => '+998 90 123 45 67',
                        'class' => 'form-control'
                    ])->label(Yii::t('app', 'Phone Number') . ' *') ?>
                </div>
            </div>
            
            <?= $form->field($model, 'customer_email')->textInput([
                'placeholder' => 'email@example.com',
                'class' => 'form-control'
            ])->label(Yii::t('app', 'Email') . ' (' . Yii::t('app', 'optional') . ')') ?>
            
            <!-- Delivery Info -->
            <h4 class="mt-4"><i class="fas fa-map-marker-alt"></i> <?= Yii::t('app', 'Delivery Address') ?></h4>
            
            <?= $form->field($model, 'delivery_address')->textarea([
                'rows' => 3,
                'placeholder' => Yii::t('app', 'Street, Building, Apartment'),
                'class' => 'form-control'
            ])->label(Yii::t('app', 'Address') . ' *') ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'delivery_city')->textInput([
                        'placeholder' => Yii::t('app', 'City'),
                        'class' => 'form-control',
                        'value' => 'Tashkent'
                    ])->label(Yii::t('app', 'City')) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'delivery_zone')->textInput([
                        'placeholder' => Yii::t('app', 'Zone/District'),
                        'class' => 'form-control'
                    ])->label(Yii::t('app', 'Zone')) ?>
                </div>
            </div>
            
            <!-- Payment Method -->
            <h4 class="mt-4"><i class="fas fa-credit-card"></i> <?= Yii::t('app', 'Payment Method') ?></h4>
            
            <div class="payment-method">
                <div class="payment-option selected" onclick="selectPayment('cash', this)">
                    <i class="fas fa-money-bill-wave"></i>
                    <strong><?= Yii::t('app', 'Cash on Delivery') ?></strong>
                </div>
                <div class="payment-option" onclick="selectPayment('online', this)">
                    <i class="fas fa-credit-card"></i>
                    <strong><?= Yii::t('app', 'Online Payment') ?></strong>
                    <small class="d-block mt-1"><?= Yii::t('app', 'Coming soon') ?></small>
                </div>
            </div>
            
            <?= $form->field($model, 'payment_method')->hiddenInput(['value' => 'cash'])->label(false) ?>
            
            <!-- Notes -->
            <h4 class="mt-4"><i class="fas fa-comment"></i> <?= Yii::t('app', 'Order Notes') ?></h4>
            
            <?= $form->field($model, 'notes')->textarea([
                'rows' => 3,
                'placeholder' => Yii::t('app', 'Special instructions (optional)'),
                'class' => 'form-control'
            ])->label(false) ?>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    
    <!-- Order Summary -->
    <div class="col-md-5">
        <div class="order-summary">
            <h4><?= Yii::t('app', 'Order Summary') ?></h4>
            
            <div class="order-items">
                <?php foreach ($cartItems as $item): ?>
                    <div class="order-item">
                        <div>
                            <strong><?= Html::encode($item->product->getName()) ?></strong>
                            <?php if ($item->productSize): ?>
                                <br><small class="text-muted"><?= Html::encode($item->productSize->getSizeName()) ?></small>
                            <?php endif; ?>
                            <br><small class="text-muted">× <?= $item->quantity ?></small>
                        </div>
                        <div>
                            <strong><?= Yii::$app->formatter->asCurrency($item->getSubtotal(), 'UZS') ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="mt-3">
                <div class="summary-row">
                    <span><?= Yii::t('app', 'Subtotal') ?>:</span>
                    <span><?= Yii::$app->formatter->asCurrency($subtotal, 'UZS') ?></span>
                </div>
                
                <div class="summary-row">
                    <span><?= Yii::t('app', 'Delivery Fee') ?>:</span>
                    <span><?= Yii::$app->formatter->asCurrency($deliveryFee, 'UZS') ?></span>
                </div>
                
                <div class="summary-row total">
                    <span><?= Yii::t('app', 'Total') ?>:</span>
                    <span><?= Yii::$app->formatter->asCurrency($subtotal + $deliveryFee, 'UZS') ?></span>
                </div>
            </div>
            
            <button type="button" class="btn-place-order" onclick="submitOrder()">
                <i class="fas fa-check-circle"></i> <?= Yii::t('app', 'Place Order') ?>
            </button>
            
            <div class="text-center mt-3">
                <small class="text-muted">
                    <i class="fas fa-shield-alt"></i> <?= Yii::t('app', 'Your data is protected') ?>
                </small>
            </div>
        </div>
    </div>
</div>

<script>
function selectPayment(method, element) {
    document.querySelectorAll('.payment-option').forEach(el => el.classList.remove('selected'));
    element.classList.add('selected');
    document.querySelector('input[name="Order[payment_method]"]').value = method;
}

function submitOrder() {
    const form = document.getElementById('checkout-form');
    form.submit();
}
</script>
