<?php

/** @var yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\helpers\Url;
use common\models\Cart;

$this->registerCsrfMetaTags();
$language = Yii::$app->language;

// Get cart count
$sessionId = Yii::$app->session->getId();
$cartCount = Cart::getCartCount($sessionId);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> - Modern Coffee Shop</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #6f4e37;
            --secondary-color: #d4af37;
            --accent-color: #ff6b6b;
            --dark-color: #2c1810;
            --light-color: #f8f5f2;
        }


        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('/images/backgr.jpg');
            background-size: cover;
            background-position: center;
            /* position: relative;
            z-index: 2; */
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.61);
            backdrop-filter: blur(1px);
            z-index: -1;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-color));
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 1.8rem;
            color: var(--secondary-color);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-link:hover {
            color: var(--secondary-color) !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            color: var(--secondary-color) !important;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .language-switcher .dropdown-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
        }

        .language-switcher .dropdown-menu {
            background: white;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .language-switcher .dropdown-item {
            color: var(--dark-color);
            padding: 10px 20px;
        }

        .language-switcher .dropdown-item:hover {
            background: var(--light-color);
            color: var(--primary-color);
        }

        /* Footer */
        footer {
            margin-top: auto;
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            color: white;
            padding: 3rem 0 1rem;
        }

        footer h5 {
            color: var(--secondary-color);
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        footer a:hover {
            color: var(--secondary-color);
            padding-left: 5px;
        }

        footer .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }

        footer .social-links a:hover {
            background: var(--secondary-color);
            color: var(--dark-color);
            transform: translateY(-5px);
        }

        /* Content */
        main {
            padding: 2rem 0;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>

    <?php $this->head() ?>
</head>

<body style="min-height: 100vh; display: flex; flex-direction: column;">
    <?php $this->beginBody() ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= Url::to(['site/index', 'language' => $language]) ?>">
                <i class="fas fa-coffee"></i>
                Modern Coffee Shop
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index' ? 'active' : '' ?>"
                            href="<?= Url::to(['site/index', 'language' => $language]) ?>">
                            <i class="fas fa-home"></i> <?= Yii::t('app', 'Home') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= Yii::$app->controller->id == 'product' ? 'active' : '' ?>"
                            href="<?= Url::to(['product/index', 'language' => $language]) ?>">
                            <i class="fas fa-coffee"></i> <?= Yii::t('app', 'Menu') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'about' ? 'active' : '' ?>"
                            href="<?= Url::to(['site/about', 'language' => $language]) ?>">
                            <i class="fas fa-info-circle"></i> <?= Yii::t('app', 'About') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'contact' ? 'active' : '' ?>"
                            href="<?= Url::to(['site/contact', 'language' => $language]) ?>">
                            <i class="fas fa-envelope"></i> <?= Yii::t('app', 'Contact') ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= Yii::$app->controller->id == 'cart' ? 'active' : '' ?>"
                            href="<?= Url::to(['cart/index', 'language' => $language]) ?>"
                            style="position: relative;">
                            <i class="fas fa-shopping-cart"></i> <?= Yii::t('app', 'Cart') ?>
                            <?php if ($cartCount > 0): ?>
                                <span class="cart-badge"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>

                    <!-- Language Switcher -->
                    <li class="nav-item dropdown language-switcher ms-3">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe"></i>
                            <?php
                            $languages = ['en' => 'EN', 'uz' => 'UZ', 'ru' => 'RU'];
                            echo $languages[$language];
                            ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= Url::current(['language' => 'en']) ?>">
                                    <i class="fas fa-flag-usa"></i> English
                                </a></li>
                            <li><a class="dropdown-item" href="<?= Url::current(['language' => 'uz']) ?>">
                                    <i class="fas fa-flag"></i> O'zbekcha
                                </a></li>
                            <li><a class="dropdown-item" href="<?= Url::current(['language' => 'ru']) ?>">
                                    <i class="fas fa-flag"></i> Русский
                                </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    <div class="container mt-3">
        <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
            <div class="alert alert-<?= $type == 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Main Content -->
    <main style="flex: 1;">
        <div class="container" style="padding: 2rem 0;">
            <?= $content ?>
        </div>
    </main>

    <!-- Footer -->
    <footer style="margin-top: auto; background: linear-gradient(135deg, var(--dark-color), var(--primary-color)); color: white; padding: 3rem 0 1rem;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-coffee"></i> Modern Coffee Shop</h5>
                    <p><?= Yii::t('app', 'Your favorite place for quality coffee, delicious desserts, and fresh juices.') ?></p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <h5><?= Yii::t('app', 'Quick Links') ?></h5>
                    <ul class="list-unstyled">
                        <li><a href="<?= Url::to(['site/index', 'language' => $language]) ?>"><i class="fas fa-angle-right"></i> <?= Yii::t('app', 'Home') ?></a></li>
                        <li><a href="<?= Url::to(['product/index', 'language' => $language]) ?>"><i class="fas fa-angle-right"></i> <?= Yii::t('app', 'Menu') ?></a></li>
                        <li><a href="<?= Url::to(['site/about', 'language' => $language]) ?>"><i class="fas fa-angle-right"></i> <?= Yii::t('app', 'About Us') ?></a></li>
                        <li><a href="<?= Url::to(['site/contact', 'language' => $language]) ?>"><i class="fas fa-angle-right"></i> <?= Yii::t('app', 'Contact') ?></a></li>
                        <li><a href="<?= Url::to(['order/track', 'language' => $language]) ?>"><i class="fas fa-angle-right"></i> <?= Yii::t('app', 'Track Order') ?></a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-4">
                    <h5><?= Yii::t('app', 'Contact Info') ?></h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt"></i> <?= \common\models\Settings::get('address_' . $language, 'Tashkent, Uzbekistan') ?></li>
                        <li><i class="fas fa-phone"></i> <?= \common\models\Settings::get('phone', '+998 90 123 45 67') ?></li>
                        <li><i class="fas fa-envelope"></i> <?= \common\models\Settings::get('email', 'info@coffeeshop.uz') ?></li>
                        <li><i class="fas fa-clock"></i> <?= Yii::t('app', 'Open daily: 8:00 - 22:00') ?></li>
                    </ul>
                </div>
            </div>

            <hr style="border-color: rgba(255,255,255,0.1);">

            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="mb-0">&copy; <?= date('Y') ?> Modern Coffee Shop. <?= Yii::t('app', 'All rights reserved.') ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Auto hide alerts
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            });
        }, 5000);
    </script>

    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage() ?>