<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;
use common\models\Product;
use common\models\Category;

/**
 * Product controller
 */
class ProductController extends BaseController
{
    /**
     * Lists all products
     */
    public function actionIndex($category = null, $sort = null, $min_price = null, $max_price = null)
    {
        $query = Product::find()
            ->where(['status' => Product::STATUS_ACTIVE])
            ->with(['category', 'sizes']);

        // Filter by category
        if ($category) {
            $categoryModel = Category::findOne(['slug' => $category, 'status' => Category::STATUS_ACTIVE]);
            if ($categoryModel) {
                $query->andWhere(['category_id' => $categoryModel->id]);
            }
        }

        // Filter by price range
        if ($min_price !== null) {
            $query->andWhere(['>=', 'price', $min_price]);
        }
        if ($max_price !== null) {
            $query->andWhere(['<=', 'price', $max_price]);
        }

        // Sorting
        switch ($sort) {
            case 'price_asc':
                $query->orderBy(['price' => SORT_ASC]);
                break;
            case 'price_desc':
                $query->orderBy(['price' => SORT_DESC]);
                break;
            case 'popular':
                $query->orderBy(['view_count' => SORT_DESC]);
                break;
            case 'newest':
                $query->orderBy(['created_at' => SORT_DESC]);
                break;
            default:
                $query->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_DESC]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['pageSize'],
            ],
        ]);

        // Get categories for filter
        $categories = Category::getActiveCategories();

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'categories' => $categories,
            'selectedCategory' => $category,
            'sort' => $sort,
            'min_price' => $min_price,
            'max_price' => $max_price,
        ]);
    }

    /**
     * Display products by category
     */
    public function actionCategory($slug)
    {
        $category = Category::findOne(['slug' => $slug, 'status' => Category::STATUS_ACTIVE]);
        
        if (!$category) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested category does not exist.'));
        }

        $query = Product::find()
            ->where(['category_id' => $category->id, 'status' => Product::STATUS_ACTIVE])
            ->with(['sizes'])
            ->orderBy(['sort_order' => SORT_ASC, 'id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['pageSize'],
            ],
        ]);

        return $this->render('category', [
            'category' => $category,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param string $slug
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($slug)
    {
        $model = Product::findOne(['slug' => $slug, 'status' => Product::STATUS_ACTIVE]);
        
        if (!$model) {
            throw new NotFoundHttpException(Yii::t('app', 'The requested product does not exist.'));
        }

        // Increment view count
        $model->incrementViewCount();

        // Get related products (same category)
        $relatedProducts = Product::find()
            ->where(['category_id' => $model->category_id, 'status' => Product::STATUS_ACTIVE])
            ->andWhere(['!=', 'id', $model->id])
            ->limit(4)
            ->all();

        return $this->render('view', [
            'model' => $model,
            'relatedProducts' => $relatedProducts,
        ]);
    }

    /**
     * Search products
     */
    public function actionSearch($q = '')
    {
        $query = Product::find()
            ->where(['status' => Product::STATUS_ACTIVE]);

        if ($q) {
            $lang = Yii::$app->language;
            $nameField = 'name_' . $lang;
            $descField = 'description_' . $lang;
            
            $query->andWhere([
                'or',
                ['like', $nameField, $q],
                ['like', $descField, $q],
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['pageSize'],
            ],
        ]);

        return $this->render('search', [
            'dataProvider' => $dataProvider,
            'searchQuery' => $q,
        ]);
    }
}
