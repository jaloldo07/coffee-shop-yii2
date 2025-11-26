<?php

/** @var yii\web\View $this */
/** @var yii\base\DynamicModel $model */
/** @var string $phone */
/** @var string $email */
/** @var string $address */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = Yii::t('app', 'Contact Us');
?>

<style>
    
    .contact-box {
        background: white;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        height: 100%;
    }
    
    .contact-box h3 {
        color: var(--primary-color);
        margin-bottom: 1.5rem;
        font-weight: bold;
    }
    
    .contact-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: var(--light-color);
        border-radius: 10px;
        transition: all 0.3s;
    }
    
    .contact-info-item:hover {
        background: var(--primary-color);
        color: white;
        transform: translateX(10px);
    }
    
    .contact-info-item i {
        font-size: 2rem;
        color: var(--primary-color);
        margin-right: 1rem;
        width: 50px;
        text-align: center;
    }
    
    .contact-info-item:hover i {
        color: var(--secondary-color);
    }
    
    .contact-info-item div h5 {
        margin: 0 0 0.5rem;
        font-weight: bold;
    }
    
    .contact-info-item div p {
        margin: 0;
        color: #666;
    }
    
    .contact-info-item:hover div p {
        color: rgba(255,255,255,0.9);
    }
    
    .form-control {
        border-radius: 10px;
        border: 2px solid var(--light-color);
        padding: 12px 20px;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(111, 78, 55, 0.25);
    }
    
    .btn-send {
        background: var(--primary-color);
        color: white;
        padding: 15px 40px;
        border: none;
        border-radius: 10px;
        font-weight: bold;
        font-size: 1.1rem;
        transition: all 0.3s;
    }
    
    .btn-send:hover {
        background: var(--dark-color);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }
    
    .map-container {
        background: var(--light-color);
        border-radius: 15px;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 2rem;
    }
    
    .map-container i {
        font-size: 5rem;
        color: var(--primary-color);
        opacity: 0.3;
    }
</style>


<!-- Contact Info -->
<div class="row mb-5">
    <div class="col-md-4">
        <div class="contact-info-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h5><?= Yii::t('app', 'Address') ?></h5>
                <p><?= Html::encode($address) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="contact-info-item">
            <i class="fas fa-phone"></i>
            <div>
                <h5><?= Yii::t('app', 'Phone') ?></h5>
                <p><?= Html::encode($phone) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="contact-info-item">
            <i class="fas fa-envelope"></i>
            <div>
                <h5><?= Yii::t('app', 'Email') ?></h5>
                <p><?= Html::encode($email) ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Map -->
<div class="map-container">
    <i class="fas fa-map-marked-alt"></i>
    <p class="text-muted"><?= Yii::t('app', 'Map will be integrated here') ?></p>
</div>

<!-- Contact Form -->
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="contact-box">
            <h3><?= Yii::t('app', 'Send us a Message') ?></h3>
            
            <?php $form = ActiveForm::begin(['options' => ['class' => 'contact-form']]); ?>
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'name')->textInput([
                        'placeholder' => Yii::t('app', 'Your Name'),
                        'class' => 'form-control'
                    ])->label(false) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->textInput([
                        'placeholder' => Yii::t('app', 'Your Email'),
                        'class' => 'form-control'
                    ])->label(false) ?>
                </div>
            </div>
            
            <?= $form->field($model, 'subject')->textInput([
                'placeholder' => Yii::t('app', 'Subject'),
                'class' => 'form-control'
            ])->label(false) ?>
            
            <?= $form->field($model, 'message')->textarea([
                'rows' => 6,
                'placeholder' => Yii::t('app', 'Your Message'),
                'class' => 'form-control'
            ])->label(false) ?>
            
            <div class="text-center">
                <?= Html::submitButton(
                    '<i class="fas fa-paper-plane"></i> ' . Yii::t('app', 'Send Message'),
                    ['class' => 'btn-send']
                ) ?>
            </div>
            
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
