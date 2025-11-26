# Modern Coffee Shop - Yii2 Advanced Framework

A complete, modern, multilingual (EN/UZ/RU) coffee shop website built with Yii2 Advanced Template.

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Database Setup](#database-setup)
- [Configuration](#configuration)
- [Project Structure](#project-structure)
- [Usage Guide](#usage-guide)
- [Admin Panel](#admin-panel)
- [Multilingual Support](#multilingual-support)
- [Customization](#customization)

## ✨ Features

### Public Website
- **Homepage**: Hero slider, promotions, featured products
- **Product Catalog**: Coffee, Desserts, Juices with filters
- **Product Details**: Full description, nutrition info, image gallery
- **Shopping Cart**: Add/update/remove items with real-time updates
- **Checkout**: Customer details, delivery address, payment method
- **Order Tracking**: Track order status in real-time
- **About & Contact Pages**: Company information and contact form
- **Multi-language**: English, Uzbek, Russian

### Admin Panel
- **Dashboard**: Sales analytics, order statistics, revenue charts
- **Product Management**: CRUD operations with multi-language support
- **Category Management**: Coffee, Desserts, Juices
- **Order Management**: Update status, view details
- **Promotions**: Time-limited discounts
- **Slider Management**: Homepage hero slider
- **Settings**: Delivery fees, contact information
- **User Management**: Admin and Manager roles

## 📦 Requirements

- PHP >= 7.4
- MySQL >= 5.7
- Composer
- Apache/Nginx with mod_rewrite
- Yii2 Advanced Template

## 🚀 Installation

### Step 1: Install Yii2 Advanced Template

```bash
composer create-project --prefer-dist yiisoft/yii2-app-advanced coffee-shop
cd coffee-shop
```

### Step 2: Initialize Environment

```bash
php init
```

Select **Development** environment.

### Step 3: Replace Files

Copy all files from this package to your Yii2 project, replacing existing files:

```
coffee-shop-yii2/
├── backend/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   └── views/
├── common/
│   ├── components/
│   ├── config/
│   └── models/
├── console/
│   └── migrations/
└── frontend/
    ├── config/
    ├── controllers/
    ├── models/
    └── views/
```

### Step 4: Install Dependencies

```bash
composer install
```

## 🗄️ Database Setup

### 1. Create Database

```sql
CREATE DATABASE coffee_shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Configure Database Connection

Edit `common/config/main-local.php`:

```php
'db' => [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=coffee_shop_db',
    'username' => 'root',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
],
```

### 3. Run Migrations

```bash
php yii migrate --migrationPath=@console/migrations
```

This will create all necessary tables and insert default data including:
- Default categories (Coffee, Desserts, Juices)
- Admin user (username: admin, password: admin123)
- Default settings

### 4. Create Upload Directories

```bash
mkdir -p frontend/web/uploads/{products,categories,sliders,promotions,products/gallery}
chmod -R 777 frontend/web/uploads
```

## ⚙️ Configuration

### URL Configuration

#### Frontend (nginx)

```nginx
server {
    listen 80;
    server_name coffeeshop.local;
    root /path/to/coffee-shop/frontend/web;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

#### Backend (nginx)

```nginx
server {
    listen 80;
    server_name admin.coffeeshop.local;
    root /path/to/coffee-shop/backend/web;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Language Configuration

Edit `common/config/params.php` to customize languages:

```php
'languages' => [
    'en' => 'English',
    'uz' => 'O\'zbekcha',
    'ru' => 'Русский'
],
'defaultLanguage' => 'en',
```

## 📁 Project Structure

```
coffee-shop/
├── backend/                    # Admin panel
│   ├── controllers/           # Backend controllers
│   │   ├── SiteController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── OrderController.php
│   │   ├── PromotionController.php
│   │   └── SettingsController.php
│   ├── models/                # Backend-specific models
│   └── views/                 # Admin panel views
├── common/
│   ├── components/            # Reusable components
│   │   ├── CartComponent.php
│   │   └── LanguageComponent.php
│   ├── config/                # Common configuration
│   ├── models/                # Shared models
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductSize.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Cart.php
│   │   ├── Promotion.php
│   │   ├── Slider.php
│   │   └── Settings.php
│   └── messages/              # Translation files
│       ├── en/
│       ├── uz/
│       └── ru/
├── console/
│   └── migrations/            # Database migrations
├── frontend/                   # Public website
│   ├── controllers/           # Frontend controllers
│   │   ├── SiteController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   └── OrderController.php
│   └── views/                 # Public website views
└── vendor/                     # Dependencies
```

## 📖 Usage Guide

### Public Website URLs

- **Homepage**: `http://coffeeshop.local/en` (or /uz, /ru)
- **Menu**: `http://coffeeshop.local/en/menu`
- **Category**: `http://coffeeshop.local/en/menu/coffee`
- **Product**: `http://coffeeshop.local/en/product/cappuccino`
- **Cart**: `http://coffeeshop.local/en/cart`
- **Checkout**: `http://coffeeshop.local/en/checkout`
- **Order Tracking**: `http://coffeeshop.local/en/order/track`
- **About**: `http://coffeeshop.local/en/about`
- **Contact**: `http://coffeeshop.local/en/contact`

### Admin Panel

**URL**: `http://admin.coffeeshop.local`

**Default Login**:
- Username: `admin`
- Password: `admin123`

⚠️ **Important**: Change the default password immediately after first login!

### Admin Panel Features

#### Dashboard
- Total sales statistics
- Orders by status (Pending, Preparing, Delivered)
- Best-selling products
- Monthly revenue chart

#### Products
1. Go to **Products** → **Manage Products**
2. Click **Create Product**
3. Fill in details:
   - Names (EN, UZ, RU)
   - Descriptions (EN, UZ, RU)
   - Category
   - Price
   - Upload image
   - Add sizes (optional)
   - Mark as featured (optional)

#### Categories
- Default categories: Coffee, Desserts, Juices
- Can add more categories as needed
- Each category has multilingual support

#### Orders
1. View all orders
2. Update order status:
   - Pending → Accepted → Preparing → On the Way → Delivered
3. Update payment status
4. Add admin notes

#### Promotions
1. Create time-limited discounts
2. Set discount type: Percentage or Fixed amount
3. Set minimum order amount (optional)
4. Add promotional images

#### Settings
- **Delivery Configuration**: Delivery fee, minimum order, free delivery threshold
- **Contact Information**: Phone, email, address
- **Site Settings**: Site name in all languages

## 🌍 Multilingual Support

### Language Switching

The website automatically detects language from URL:
- `/en/` - English
- `/uz/` - Uzbek
- `/ru/` - Russian

Users can switch languages using the language selector in the header.

### Adding Translations

1. Create translation files in `common/messages/[lang]/app.php`

Example `common/messages/en/app.php`:
```php
<?php
return [
    'Home' => 'Home',
    'Menu' => 'Menu',
    'About Us' => 'About Us',
    'Contact' => 'Contact',
    'Add to Cart' => 'Add to Cart',
    // Add more translations
];
```

2. Use in views:
```php
<?= Yii::t('app', 'Add to Cart') ?>
```

## 🎨 Customization

### Changing Colors/Styles

Edit frontend/web/css/main.css:

```css
:root {
    --primary-color: #6f4e37;  /* Coffee brown */
    --secondary-color: #d4af37; /* Gold */
    --accent-color: #ff6b6b;   /* Red for promotions */
}
```

### Adding New Product Attributes

1. Create migration:
```bash
php yii migrate/create add_attribute_to_product
```

2. Add column in migration:
```php
$this->addColumn('{{%product}}', 'new_attribute', $this->string());
```

3. Update model rules in `common/models/Product.php`

4. Update forms and views

### Email Notifications

Configure mailer in `common/config/main-local.php`:

```php
'mailer' => [
    'class' => 'yii\swiftmailer\Mailer',
    'transport' => [
        'class' => 'Swift_SmtpTransport',
        'host' => 'smtp.gmail.com',
        'username' => 'your-email@gmail.com',
        'password' => 'your-password',
        'port' => '587',
        'encryption' => 'tls',
    ],
],
```

## 🔒 Security

### Best Practices

1. **Change default admin password**
2. **Use HTTPS** in production
3. **Keep Yii2 updated**: `composer update`
4. **Set proper file permissions**:
   ```bash
   chmod -R 755 frontend/web
   chmod -R 755 backend/web
   ```
5. **Disable debug mode** in production
6. **Use strong database passwords**

### User Roles

- **admin**: Full access to all features
- **manager**: Can manage products and orders
- **user**: Regular customer (future feature)

## 🐛 Troubleshooting

### Common Issues

**Migration Error**: 
```bash
# Clear cache and retry
php yii cache/flush-all
php yii migrate
```

**Permission Denied**:
```bash
chmod -R 777 frontend/runtime
chmod -R 777 backend/runtime
```

**Pretty URLs Not Working**:
- Ensure mod_rewrite is enabled
- Check .htaccess file exists
- Verify virtual host configuration

## 📝 License

This project is open-source and available under the MIT License.

## 🤝 Support

For issues or questions:
- Create an issue on GitHub
- Email: support@coffeeshop.com

## 🚀 Deployment

### Production Checklist

- [ ] Set YII_ENV to 'prod' in index.php files
- [ ] Disable debug mode (YII_DEBUG = false)
- [ ] Configure production database
- [ ] Set up SSL certificate
- [ ] Configure email settings
- [ ] Set proper file permissions
- [ ] Create database backups
- [ ] Change default admin credentials
- [ ] Test all functionality
- [ ] Configure caching (Redis/Memcached)

---

**Version**: 1.0.0  
**Last Updated**: 2025  
**Built with**: Yii2 Advanced Template, Bootstrap 5, MySQL
