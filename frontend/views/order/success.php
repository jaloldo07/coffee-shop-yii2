<?php

/** @var yii\web\View $this */
/** @var common\models\Order $order */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Order Successful');
$language = Yii::$app->language;

?>

<style>
    .success-container {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 3rem auto;
    }
    
    .success-icon {
        width: 120px;
        height: 120px;
        background: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        animation: scaleIn 0.5s ease;
    }
    
    .success-icon i {
        font-size: 4rem;
        color: white;
    }
    
    @keyframes scaleIn {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    .success-container h1 {
        color: var(--primary-color);
        font-weight: bold;
        margin-bottom: 1rem;
    }
    
    .order-number {
        font-size: 1.5rem;
        color: var(--dark-color);
        font-weight: bold;
        background: var(--light-color);
        padding: 1rem 2rem;
        border-radius: 15px;
        display: inline-block;
        margin: 2rem 0;
    }
    
    .order-details {
        background: var(--light-color);
        padding: 2rem;
        border-radius: 15px;
        margin: 2rem 0;
        text-align: left;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.8rem 0;
        border-bottom: 1px solid #ddd;
    }
    
    .detail-row:last-child {
        border-bottom: none;
        font-weight: bold;
        font-size: 1.2rem;
        color: var(--primary-color);
    }
    
    .btn-track {
        background: var(--primary-color);
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: bold;
        margin: 1rem 0.5rem;
        transition: all 0.3s;
        display: inline-block;
        text-decoration: none;
    }
    
    .btn-track:hover {
        background: var(--dark-color);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .btn-continue-shopping {
        background: var(--secondary-color);
        color: var(--dark-color);
        padding: 15px 40px;
        border: none;
        border-radius: 25px;
        font-size: 1.1rem;
        font-weight: bold;
        margin: 1rem 0.5rem;
        transition: all 0.3s;
        display: inline-block;
        text-decoration: none;
    }
    
    .btn-continue-shopping:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }
</style>

<div class="success-container">
    <div class="success-icon">
        <i class="fas fa-check"></i>
    </div>
    
    <h1><?= Yii::t('app', 'Order Placed Successfully!') ?></h1>
    <p class="lead"><?= Yii::t('app', 'Thank you for your order') ?></p>
    
    <div class="order-number">
        <?= Yii::t('app', 'Order Number') ?>: <strong><?= Html::encode($order->order_number) ?></strong>
    </div>
    
    <div class="order-details">
        <div class="detail-row">
            <span><?= Yii::t('app', 'Customer') ?>:</span>
            <strong><?= Html::encode($order->customer_name) ?></strong>
        </div>
        <div class="detail-row">
            <span><?= Yii::t('app', 'Phone') ?>:</span>
            <strong><?= Html::encode($order->customer_phone) ?></strong>
        </div>
        <div class="detail-row">
            <span><?= Yii::t('app', 'Payment Method') ?>:</span>
            <strong><?= $order->getPaymentMethodLabel() ?></strong>
        </div>
        <div class="detail-row">
            <span><?= Yii::t('app', 'Total Amount') ?>:</span>
            <strong><?= Yii::$app->formatter->asCurrency($order->total_amount, 'UZS') ?></strong>
        </div>
    </div>
    
    <p class="text-muted mb-4">
        <i class="fas fa-info-circle"></i>
        <?= Yii::t('app', 'We will contact you shortly to confirm your order.') ?>
    </p>
    
    <div>
        <a href="<?= Url::to(['order/track', 'order_number' => $order->order_number, 'language' => $language]) ?>" class="btn-track">
            <i class="fas fa-map-marker-alt"></i> <?= Yii::t('app', 'Track Order') ?>
        </a>
        <a href="<?= Url::to(['product/index']) ?>?language=<?= $language ?>" class="btn-continue-shopping">
            <i class="fas fa-coffee"></i> <?= Yii::t('app', 'Continue Shopping') ?>
        </a>
    </div>
</div>
