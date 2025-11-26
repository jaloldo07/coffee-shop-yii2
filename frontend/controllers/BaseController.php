<?php
namespace frontend\controllers;

use yii\web\Controller;

class BaseController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        
        // Get language from URL parameter
        $language = \Yii::$app->request->get('language', 'en');
        
        // Validate language
        if (in_array($language, ['en', 'uz', 'ru'])) {
            \Yii::$app->language = $language;
        } else {
            \Yii::$app->language = 'en';
        }
        
        return true;
    }
}