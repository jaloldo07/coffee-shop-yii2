<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use common\models\Order;
use common\models\Product;
use common\models\OrderItem;

/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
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
        ];
    }

    /**
     * Displays homepage (Dashboard).
     *
     * @return string
     */
    public function actionIndex()
    {
        // Check if user is admin or manager
        if (!Yii::$app->user->identity->isAdmin() && !Yii::$app->user->identity->isManager()) {
            return $this->redirect(['site/login']);
        }

        // Total orders
        $totalOrders = Order::find()->count();
        
        // Orders by status
        $pendingOrders = Order::find()->where(['status' => Order::STATUS_PENDING])->count();
        $acceptedOrders = Order::find()->where(['status' => Order::STATUS_ACCEPTED])->count();
        $preparingOrders = Order::find()->where(['status' => Order::STATUS_PREPARING])->count();
        $onWayOrders = Order::find()->where(['status' => Order::STATUS_ON_WAY])->count();
        $deliveredOrders = Order::find()->where(['status' => Order::STATUS_DELIVERED])->count();
        
        // Total sales
        $totalSales = Order::find()
            ->where(['status' => Order::STATUS_DELIVERED])
            ->sum('total_amount') ?? 0;
        
        // Today's sales
        $todayStart = strtotime('today');
        $todayEnd = strtotime('tomorrow') - 1;
        $todaySales = Order::find()
            ->where(['status' => Order::STATUS_DELIVERED])
            ->andWhere(['>=', 'created_at', $todayStart])
            ->andWhere(['<=', 'created_at', $todayEnd])
            ->sum('total_amount') ?? 0;
        
        // Best selling products
        $bestSellingProducts = OrderItem::find()
            ->select(['product_id', 'product_name', 'SUM(quantity) as total_quantity'])
            ->groupBy(['product_id'])
            ->orderBy(['total_quantity' => SORT_DESC])
            ->limit(10)
            ->asArray()
            ->all();
        
        // Recent orders
        $recentOrders = Order::find()
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();
        
        // Monthly revenue (last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = strtotime("first day of -$i month");
            $monthEnd = strtotime("last day of -$i month");
            $monthName = date('M Y', $monthStart);
            
            $revenue = Order::find()
                ->where(['status' => Order::STATUS_DELIVERED])
                ->andWhere(['>=', 'created_at', $monthStart])
                ->andWhere(['<=', 'created_at', $monthEnd])
                ->sum('total_amount') ?? 0;
            
            $monthlyRevenue[$monthName] = $revenue;
        }
        
        // Product counts
        $totalProducts = Product::find()->count();
        $activeProducts = Product::find()->where(['status' => Product::STATUS_ACTIVE])->count();
        $featuredProducts = Product::find()->where(['is_featured' => true])->count();

        return $this->render('index', [
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'acceptedOrders' => $acceptedOrders,
            'preparingOrders' => $preparingOrders,
            'onWayOrders' => $onWayOrders,
            'deliveredOrders' => $deliveredOrders,
            'totalSales' => $totalSales,
            'todaySales' => $todaySales,
            'bestSellingProducts' => $bestSellingProducts,
            'recentOrders' => $recentOrders,
            'monthlyRevenue' => $monthlyRevenue,
            'totalProducts' => $totalProducts,
            'activeProducts' => $activeProducts,
            'featuredProducts' => $featuredProducts,
        ]);
    }

    /**
     * Login action.
     *
     * @return string|\yii\web\Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            // Check if user is admin or manager
            if (Yii::$app->user->identity->isAdmin() || Yii::$app->user->identity->isManager()) {
                return $this->goBack();
            } else {
                Yii::$app->user->logout();
                Yii::$app->session->setFlash('error', 'Access denied. Only admin and manager can access this panel.');
            }
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return \yii\web\Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
