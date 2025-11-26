<?php
return [
    'adminEmail' => 'admin@coffeeshop.com',
    'supportEmail' => 'support@coffeeshop.com',
    'senderEmail' => 'noreply@coffeeshop.com',
    'senderName' => 'Modern Coffee Shop',
    'user.passwordResetTokenExpire' => 3600,
    'user.passwordMinLength' => 8,
    
    // Pagination
    'pageSize' => 12,
    'adminPageSize' => 20,
    
    // Upload settings
    'uploadPath' => '@frontend/web/uploads',
    'uploadUrl' => '@web/uploads',
    'maxFileSize' => 2097152, // 2MB
    
    // Site settings
    'languages' => ['en' => 'English', 'uz' => 'O\'zbekcha', 'ru' => 'Русский'],
    'defaultLanguage' => 'en',
    
    // Cart settings
    'cartSessionKey' => 'coffee_shop_cart',
    
    // Currency
    'currency' => 'UZS',
    'currencySymbol' => 'so\'m',
];
