<?php

namespace common\components;

use Yii;
use yii\base\BootstrapInterface;

/**
 * Language Component
 * Handles multi-language support
 */
class LanguageComponent implements BootstrapInterface
{
    public function bootstrap($app)
    {
        // Get language from URL or cookie
        $language = $this->getLanguageFromUrl();
        
        if (!$language) {
            $language = Yii::$app->request->cookies->getValue('language', Yii::$app->params['defaultLanguage']);
        }

        // Validate language
        $availableLanguages = array_keys(Yii::$app->params['languages']);
        if (!in_array($language, $availableLanguages)) {
            $language = Yii::$app->params['defaultLanguage'];
        }

        // Set application language
        Yii::$app->language = $language;
        
        // Save to cookie
        Yii::$app->response->cookies->add(new \yii\web\Cookie([
            'name' => 'language',
            'value' => $language,
            'expire' => time() + 365 * 24 * 3600, // 1 year
        ]));
    }

    /**
     * Get language from URL
     */
    private function getLanguageFromUrl()
    {
        $pathInfo = Yii::$app->request->pathInfo;
        $parts = explode('/', $pathInfo);
        
        if (isset($parts[0]) && in_array($parts[0], array_keys(Yii::$app->params['languages']))) {
            return $parts[0];
        }
        
        return null;
    }

    /**
     * Get current language
     */
    public static function getCurrentLanguage()
    {
        return Yii::$app->language;
    }

    /**
     * Get available languages
     */
    public static function getLanguages()
    {
        return Yii::$app->params['languages'];
    }

    /**
     * Create URL with language
     */
    public static function createUrl($route, $params = [])
    {
        $language = self::getCurrentLanguage();
        
        if (is_array($route)) {
            $route['language'] = $language;
            return \yii\helpers\Url::to(array_merge($route, $params));
        } else {
            return \yii\helpers\Url::to(array_merge(['/' . $language . '/' . $route], $params));
        }
    }
}
