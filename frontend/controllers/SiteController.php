<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\Slider;
use common\models\Product;
use common\models\Category;
use common\models\Promotion;
use common\models\Settings;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends BaseController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'contact' => ['get', 'post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        // Get sliders
        $sliders = Slider::getActiveSliders();
        
        // Get active promotions
        $promotions = Promotion::getActivePromotions();
        
        // Get featured products
        $featuredProducts = Product::getFeaturedProducts(12);
        
        // Get categories
        $categories = Category::getActiveCategories();
        
        // Get products by category
        $coffeeProducts = Product::find()
            ->joinWith('category')
            ->where([Product::tableName() . '.status' => Product::STATUS_ACTIVE])
            ->andWhere([Category::tableName() . '.slug' => 'coffee'])
            ->limit(4)
            ->all();
        
        $dessertProducts = Product::find()
            ->joinWith('category')
            ->where([Product::tableName() . '.status' => Product::STATUS_ACTIVE])
            ->andWhere([Category::tableName() . '.slug' => 'desserts'])
            ->limit(4)
            ->all();
        
        $juiceProducts = Product::find()
            ->joinWith('category')
            ->where([Product::tableName() . '.status' => Product::STATUS_ACTIVE])
            ->andWhere([Category::tableName() . '.slug' => 'juices'])
            ->limit(4)
            ->all();
        
        return $this->render('index', [
            'sliders' => $sliders,
            'promotions' => $promotions,
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'coffeeProducts' => $coffeeProducts,
            'dessertProducts' => $dessertProducts,
            'juiceProducts' => $juiceProducts,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new \yii\base\DynamicModel(['name', 'email', 'subject', 'message']);
        $model->addRule(['name', 'email', 'subject', 'message'], 'required');
        $model->addRule('email', 'email');
        
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Send email logic here
            
            Yii::$app->session->setFlash('success', Yii::t('app', 'Thank you for contacting us. We will respond to you as soon as possible.'));
            return $this->refresh();
        }

        // Get contact settings
        $phone = Settings::get('phone');
        $email = Settings::get('email');
        $address = Settings::get('address_' . Yii::$app->language, Settings::get('address_en'));
        
        return $this->render('contact', [
            'model' => $model,
            'phone' => $phone,
            'email' => $email,
            'address' => $address,
        ]);
    }

    /**
     * Switch language
     */
    public function actionLanguage($lang)
    {
        $availableLanguages = array_keys(Yii::$app->params['languages']);
        
        if (in_array($lang, $availableLanguages)) {
            Yii::$app->response->cookies->add(new \yii\web\Cookie([
                'name' => 'language',
                'value' => $lang,
                'expire' => time() + 365 * 24 * 3600,
            ]));
        }
        
        // Redirect back
        $referrer = Yii::$app->request->referrer;
        if ($referrer) {
            // Update language in URL
            $referrer = preg_replace('#/(en|uz|ru)/#', '/' . $lang . '/', $referrer, 1);
            return $this->redirect($referrer);
        }
        
        return $this->redirect(['/' . $lang . '/site/index']);
    }
}
