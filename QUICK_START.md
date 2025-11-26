# QUICK START GUIDE - Modern Coffee Shop

## ⚡ 5-Minute Setup

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher  
- Composer
- Web server (Apache/Nginx)

### Step 1: Install Yii2 Advanced Template
```bash
composer create-project --prefer-dist yiisoft/yii2-app-advanced coffee-shop
cd coffee-shop
php init
# Select: 0 (Development)
```

### Step 2: Copy Project Files
Extract the `coffee-shop-yii2.zip` and copy all folders to your `coffee-shop/` directory:
```
coffee-shop-yii2/
├── backend/
├── common/
├── console/
├── frontend/
└── database/
```

Copy these to overwrite your Yii2 installation.

### Step 3: Database Setup

**Option A: Import SQL File (Recommended)**
```bash
mysql -u root -p
CREATE DATABASE coffee_shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

mysql -u root -p coffee_shop_db < database/coffee_shop_db.sql
```

**Option B: Run Migrations**
```bash
# First configure database in common/config/main-local.php
php yii migrate --migrationPath=@console/migrations
```

### Step 4: Configure Database
Edit `common/config/main-local.php`:
```php
'db' => [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=localhost;dbname=coffee_shop_db',
    'username' => 'root',
    'password' => 'YOUR_PASSWORD_HERE',
    'charset' => 'utf8mb4',
],
```

### Step 5: Set Permissions
```bash
# Linux/Mac
chmod -R 777 frontend/web/uploads
chmod -R 777 frontend/runtime
chmod -R 777 backend/runtime

# Windows - Right-click folders → Properties → Security → Edit → Full Control
```

### Step 6: Start Development Server

**Terminal 1 - Frontend:**
```bash
cd frontend/web
php -S localhost:8080
```

**Terminal 2 - Backend:**
```bash
cd backend/web
php -S localhost:8081
```

### Step 7: Access the Application

**Public Website:**
- URL: http://localhost:8080/en
- Switch Language: /en, /uz, /ru

**Admin Panel:**
- URL: http://localhost:8081
- Username: `admin`
- Password: `admin123`

**⚠️ IMPORTANT: Change the default password immediately!**

---

## 🎯 What's Ready?

### ✅ Backend (100% Complete)
- User authentication
- All database models
- Product management logic
- Order management logic
- Shopping cart system
- Multi-language support
- Admin dashboard with analytics
- Settings management

### 📋 To Implement (Views Only)
- Frontend views (Bootstrap 5)
- Backend views (AdminLTE or Bootstrap)
- CSS styling
- JavaScript interactions
- Charts (Chart.js)

---

## 🔍 Testing Checklist

- [ ] Frontend loads: http://localhost:8080/en
- [ ] Backend loads: http://localhost:8081
- [ ] Can login to admin panel (admin/admin123)
- [ ] Database has categories (Coffee, Desserts, Juices)
- [ ] Database has sample products
- [ ] Can switch languages (/en, /uz, /ru)

---

## 🐛 Common Issues

**Issue: Database connection error**
- Solution: Check credentials in `common/config/main-local.php`

**Issue: 404 errors**
- Solution: Enable mod_rewrite (Apache) or check nginx config

**Issue: Permission denied**
- Solution: Set 777 permissions on runtime/ and web/uploads/

**Issue: Composer errors**
- Solution: Run `composer install` in project root

---

## 📁 Project Structure

```
coffee-shop/
├── backend/            # Admin panel
│   ├── controllers/   # Admin controllers
│   └── views/         # Admin views (TO CREATE)
├── common/
│   ├── models/        # All models ✅
│   ├── components/    # Cart & Language ✅
│   └── config/        # Configuration ✅
├── console/
│   └── migrations/    # Database migrations ✅
├── frontend/          # Public website
│   ├── controllers/   # Frontend controllers ✅
│   └── views/         # Frontend views (TO CREATE)
└── database/
    └── coffee_shop_db.sql  # Complete database ✅
```

---

## 🚀 Next Steps

1. **Create Frontend Views**
   - Start with `frontend/views/layouts/main.php`
   - Then homepage `site/index.php`
   - Product catalog `product/index.php`

2. **Create Backend Views**
   - Start with `backend/views/layouts/main.php`
   - Dashboard `site/index.php`
   - Product CRUD views

3. **Add Styling**
   - Bootstrap 5 for frontend
   - AdminLTE or Bootstrap for backend
   - Custom CSS in web/css/

4. **Test Features**
   - Browse products
   - Add to cart
   - Checkout process
   - Order tracking
   - Admin operations

---

## 📚 Documentation

- **README.md** - Complete installation guide
- **PROJECT_SUMMARY.md** - Full project details
- **Inline comments** - All code documented

---

## 💡 Tips

1. **Use Gii** to generate CRUD views:
   ```bash
   http://localhost:8080/gii
   http://localhost:8081/gii
   ```

2. **Debug Mode**: Already enabled in development
   - Errors shown on screen
   - Debug toolbar at bottom

3. **Sample Data**: Imported from SQL file
   - Admin user created
   - 3 categories with products
   - Default settings configured

4. **URL Structure**:
   - Frontend: `/{language}/{controller}/{action}`
   - Backend: `/admin/{controller}/{action}`

---

## 🎨 Recommended Tools

- **Frontend Theme**: Bootstrap 5
- **Admin Theme**: AdminLTE 3 or CoreUI
- **Charts**: Chart.js
- **Icons**: FontAwesome or Bootstrap Icons
- **Editor**: TinyMCE or CKEditor

---

## 🔐 Security Reminders

1. ✅ Change admin password
2. ✅ Use HTTPS in production
3. ✅ Disable debug mode in production
4. ✅ Set proper file permissions
5. ✅ Keep Yii2 updated

---

## 📞 Need Help?

1. Check **README.md** for detailed info
2. Review **PROJECT_SUMMARY.md** for features
3. Yii2 Docs: https://www.yiiframework.com/doc/guide/2.0/en
4. Yii2 Forum: https://forum.yiiframework.com/

---

**🎉 You're ready to start building!**

All backend logic is complete. Just create the views and your Coffee Shop is ready to launch! 🚀☕

---

**Estimated Time**: 
- Basic views: 4-6 hours
- Complete with styling: 2-3 days
- Production-ready: 1 week

**Good luck!** 🍀
