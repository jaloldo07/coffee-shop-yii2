<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = Yii::t('app', 'About Us');
?>

<style>
    
    .about-section {
        padding: 1rem 0;
    }
    
    .about-content {
        background: #988d6eb9;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
    }
    
    .about-content h2 {
        color: #eed742ff;
        margin-bottom: 1.5rem;
        font-weight: bold;
        
    }
    
    .about-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #e7e0cdff;
        margin-bottom: 1.5rem;
    }
    
    .stats-box {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .stats-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    
    .stats-box i {
        font-size: 3rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .stats-box h3 {
        font-size: 2.5rem;
        font-weight: bold;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .stats-box p {
        color: #666;
        margin: 0;
    }
</style>


<!-- About Content -->
<div class="about-section">
    <div class="row">
        <div class="col-md-12">
            <div class="about-content">
                <h2><?= Yii::t('app', 'Welcome to Modern Coffee Shop') ?></h2>
                <p>
                    <?= Yii::t('app', 'We are passionate about providing the highest quality coffee, delicious desserts, and refreshing juices to our customers. Since our establishment, we have been committed to sourcing the finest ingredients and creating an exceptional experience for every visitor.') ?>
                </p>
                <p>
                    <?= Yii::t('app', 'Our team of skilled baristas and pastry chefs work tirelessly to craft each product with love and attention to detail. Whether you\'re looking for your morning caffeine fix, an afternoon treat, or a healthy refreshment, we have something special for everyone.') ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="row mt-5">
        <div class="col-md-3">
            <div class="stats-box">
                <i class="fas fa-coffee"></i>
                <h3>1000+</h3>
                <p><?= Yii::t('app', 'Cups Served Daily') ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-box">
                <i class="fas fa-users"></i>
                <h3>5000+</h3>
                <p><?= Yii::t('app', 'Happy Customers') ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-box">
                <i class="fas fa-star"></i>
                <h3>4.9/5</h3>
                <p><?= Yii::t('app', 'Average Rating') ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-box">
                <i class="fas fa-birthday-cake"></i>
                <h3>50+</h3>
                <p><?= Yii::t('app', 'Menu Items') ?></p>
            </div>
        </div>
    </div>
    
    <!-- Why Choose Us -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="about-content">
                <h2><?= Yii::t('app', 'Why Choose Us?') ?></h2>
                <div class="row">
                    <div class="col-md-6">
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Premium Quality') ?></h4>
                        <p><?= Yii::t('app', 'We use only the finest ingredients sourced from trusted suppliers around the world.') ?></p>
                        
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Expert Baristas') ?></h4>
                        <p><?= Yii::t('app', 'Our trained baristas ensure every cup is crafted to perfection.') ?></p>
                        
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Fast Service') ?></h4>
                        <p><?= Yii::t('app', 'Quick preparation and delivery without compromising quality.') ?></p>
                    </div>
                    <div class="col-md-6">
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Comfortable Atmosphere') ?></h4>
                        <p><?= Yii::t('app', 'Relax in our cozy and modern environment designed for your comfort.') ?></p>
                        
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Affordable Prices') ?></h4>
                        <p><?= Yii::t('app', 'Enjoy premium quality at competitive prices that won\'t break the bank.') ?></p>
                        
                        <h4><i class="fas fa-check-circle text-success"></i> <?= Yii::t('app', 'Loyalty Rewards') ?></h4>
                        <p><?= Yii::t('app', 'Earn points with every purchase and enjoy exclusive benefits.') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
