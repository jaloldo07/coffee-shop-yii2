-- Modern Coffee Shop Database
-- Yii2 Advanced Framework
-- Database: coffee_shop_db

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for user
-- ----------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `status` smallint(6) NOT NULL DEFAULT '10',
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `password_reset_token` (`password_reset_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for category
-- ----------------------------
DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) NOT NULL,
  `name_uz` varchar(255) NOT NULL,
  `name_ru` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description_en` text,
  `description_uz` text,
  `description_ru` text,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT '0',
  `status` smallint(6) DEFAULT '1',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx-category-status` (`status`),
  KEY `idx-category-slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of category
-- ----------------------------
INSERT INTO `category` VALUES 
(1, 'Coffee', 'Kofe', 'Кофе', 'coffee', 'Hot and cold coffee drinks', 'Issiq va sovuq kofe ichimliklar', 'Горячий и холодный кофе', NULL, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, 'Desserts', 'Shirinliklar', 'Десерты', 'desserts', 'Cakes, pastries, cookies and more', 'Tortlar, pishiriqlar, pechenye va boshqalar', 'Торты, выпечка, печенье и многое другое', NULL, 2, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, 'Juices', 'Sharbatlar', 'Соки', 'juices', 'Fresh juices and healthy drinks', 'Yangi sharbatlar va sog\'lom ichimliklar', 'Свежие соки и полезные напитки', NULL, 3, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- ----------------------------
-- Table structure for product
-- ----------------------------
DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `name_en` varchar(255) NOT NULL,
  `name_uz` varchar(255) NOT NULL,
  `name_ru` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description_en` text,
  `description_uz` text,
  `description_ru` text,
  `nutrition_info_en` text,
  `nutrition_info_uz` text,
  `nutrition_info_ru` text,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  `view_count` int(11) DEFAULT '0',
  `status` smallint(6) DEFAULT '1',
  `sort_order` int(11) DEFAULT '0',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx-product-category_id` (`category_id`),
  KEY `idx-product-status` (`status`),
  KEY `idx-product-is_featured` (`is_featured`),
  KEY `idx-product-slug` (`slug`),
  CONSTRAINT `fk-product-category_id` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Sample Products - Coffee
-- ----------------------------
INSERT INTO `product` VALUES 
(1, 1, 'Espresso', 'Espresso', 'Эспрессо', 'espresso', 'Strong black coffee served in a small cup', 'Kichik kosada xizmat qilinadigan kuchli qora kofe', 'Крепкий черный кофе в маленькой чашке', 'Calories: 5, Caffeine: 64mg', 'Kaloriyalar: 5, Kofein: 64mg', 'Калории: 5, Кофеин: 64мг', NULL, 15000.00, NULL, 1, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(2, 1, 'Cappuccino', 'Cappuccino', 'Капучино', 'cappuccino', 'Espresso with steamed milk and foam', 'Bug\'langan sut va ko\'pik bilan espresso', 'Эспрессо с вспененным молоком', 'Calories: 80, Caffeine: 64mg', 'Kaloriyalar: 80, Kofein: 64mg', 'Калории: 80, Кофеин: 64мг', NULL, 20000.00, 18000.00, 1, 0, 1, 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, 1, 'Latte', 'Latte', 'Латте', 'latte', 'Espresso with lots of steamed milk', 'Ko\'p bug\'langan sut bilan espresso', 'Эспрессо с большим количеством молока', 'Calories: 120, Caffeine: 64mg', 'Kaloriyalar: 120, Kofein: 64mg', 'Калории: 120, Кофеин: 64мг', NULL, 22000.00, NULL, 1, 0, 1, 3, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(4, 1, 'Americano', 'Americano', 'Американо', 'americano', 'Espresso with hot water', 'Issiq suv bilan espresso', 'Эспрессо с горячей водой', 'Calories: 10, Caffeine: 94mg', 'Kaloriyalar: 10, Kofein: 94mg', 'Калории: 10, Кофеин: 94мг', NULL, 18000.00, NULL, 1, 0, 1, 4, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- ----------------------------
-- Sample Products - Desserts
-- ----------------------------
INSERT INTO `product` VALUES 
(5, 2, 'Chocolate Cake', 'Shokoladli tort', 'Шоколадный торт', 'chocolate-cake', 'Rich chocolate cake with chocolate frosting', 'Shokolad kremli boy shokoladli tort', 'Насыщенный шоколадный торт с шоколадной глазурью', 'Calories: 350, Sugar: 35g', 'Kaloriyalar: 350, Shakar: 35g', 'Калории: 350, Сахар: 35г', NULL, 25000.00, NULL, 1, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(6, 2, 'Croissant', 'Kruassan', 'Круассан', 'croissant', 'Buttery, flaky French pastry', 'Yog\'li, qatlamli frantsuz pishiriqlari', 'Масляная слоеная французская выпечка', 'Calories: 230, Fat: 12g', 'Kaloriyalar: 230, Yog\': 12g', 'Калории: 230, Жир: 12г', NULL, 12000.00, 10000.00, 1, 0, 1, 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(7, 2, 'Cheesecake', 'Chizkeyk', 'Чизкейк', 'cheesecake', 'Creamy cheesecake with berry topping', 'Rezavorli qoplama bilan kremli chizkeyk', 'Сливочный чизкейк с ягодным топпингом', 'Calories: 320, Protein: 8g', 'Kaloriyalar: 320, Oqsil: 8g', 'Калории: 320, Белок: 8г', NULL, 28000.00, NULL, 1, 0, 1, 3, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- ----------------------------
-- Sample Products - Juices
-- ----------------------------
INSERT INTO `product` VALUES 
(8, 3, 'Orange Juice', 'Apelsin sharbati', 'Апельсиновый сок', 'orange-juice', 'Freshly squeezed orange juice', 'Yangi siqilgan apelsin sharbati', 'Свежевыжатый апельсиновый сок', 'Calories: 110, Vitamin C: 100%', 'Kaloriyalar: 110, C vitamini: 100%', 'Калории: 110, Витамин C: 100%', NULL, 15000.00, NULL, 1, 0, 1, 1, UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(9, 3, 'Green Smoothie', 'Yashil smoothie', 'Зеленый смузи', 'green-smoothie', 'Healthy green smoothie with spinach and banana', 'Ismaloq va banan bilan sog\'lom yashil smoothie', 'Полезный зеленый смузи со шпинатом и бананом', 'Calories: 150, Fiber: 5g', 'Kaloriyalar: 150, Tola: 5g', 'Калории: 150, Клетчатка: 5г', NULL, 20000.00, 18000.00, 1, 0, 1, 2, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- ----------------------------
-- Table structure for product_size
-- ----------------------------
DROP TABLE IF EXISTS `product_size`;
CREATE TABLE `product_size` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `size_name_en` varchar(255) NOT NULL,
  `size_name_uz` varchar(255) NOT NULL,
  `size_name_ru` varchar(255) NOT NULL,
  `size_value` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sort_order` int(11) DEFAULT '0',
  `status` smallint(6) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx-product_size-product_id` (`product_id`),
  CONSTRAINT `fk-product_size-product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Sample Sizes
-- ----------------------------
INSERT INTO `product_size` VALUES 
(1, 2, 'Small', 'Kichik', 'Маленький', '250ml', 18000.00, 1, 1),
(2, 2, 'Medium', 'O\'rta', 'Средний', '350ml', 20000.00, 2, 1),
(3, 2, 'Large', 'Katta', 'Большой', '450ml', 23000.00, 3, 1),
(4, 3, 'Small', 'Kichik', 'Маленький', '250ml', 20000.00, 1, 1),
(5, 3, 'Medium', 'O\'rta', 'Средний', '350ml', 22000.00, 2, 1),
(6, 3, 'Large', 'Katta', 'Большой', '450ml', 25000.00, 3, 1);

-- ----------------------------
-- Table structure for product_gallery
-- ----------------------------
DROP TABLE IF EXISTS `product_gallery`;
CREATE TABLE `product_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT '0',
  `created_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-product_gallery-product_id` (`product_id`),
  CONSTRAINT `fk-product_gallery-product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for order
-- ----------------------------
DROP TABLE IF EXISTS `order`;
CREATE TABLE `order` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `delivery_address` text NOT NULL,
  `delivery_city` varchar(255) DEFAULT NULL,
  `delivery_zone` varchar(255) DEFAULT NULL,
  `payment_method` varchar(20) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `subtotal` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) DEFAULT '0.00',
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `notes` text,
  `admin_notes` text,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx-order-order_number` (`order_number`),
  KEY `idx-order-status` (`status`),
  KEY `idx-order-created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for order_item
-- ----------------------------
DROP TABLE IF EXISTS `order_item`;
CREATE TABLE `order_item` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_size_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_size_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-order_item-order_id` (`order_id`),
  KEY `idx-order_item-product_id` (`product_id`),
  CONSTRAINT `fk-order_item-order_id` FOREIGN KEY (`order_id`) REFERENCES `order` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk-order_item-product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for promotion
-- ----------------------------
DROP TABLE IF EXISTS `promotion`;
CREATE TABLE `promotion` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_uz` varchar(255) NOT NULL,
  `title_ru` varchar(255) NOT NULL,
  `description_en` text,
  `description_uz` text,
  `description_ru` text,
  `image` varchar(255) DEFAULT NULL,
  `discount_type` varchar(20) NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(10,2) DEFAULT NULL,
  `start_date` int(11) NOT NULL,
  `end_date` int(11) NOT NULL,
  `status` smallint(6) DEFAULT '1',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-promotion-status` (`status`),
  KEY `idx-promotion-dates` (`start_date`,`end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for slider
-- ----------------------------
DROP TABLE IF EXISTS `slider`;
CREATE TABLE `slider` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title_en` varchar(255) NOT NULL,
  `title_uz` varchar(255) NOT NULL,
  `title_ru` varchar(255) NOT NULL,
  `subtitle_en` varchar(255) DEFAULT NULL,
  `subtitle_uz` varchar(255) DEFAULT NULL,
  `subtitle_ru` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `button_text_en` varchar(255) DEFAULT NULL,
  `button_text_uz` varchar(255) DEFAULT NULL,
  `button_text_ru` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT '0',
  `status` smallint(6) DEFAULT '1',
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-slider-status` (`status`),
  KEY `idx-slider-sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Table structure for settings
-- ----------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key` varchar(100) NOT NULL,
  `value` text,
  `description` varchar(255) DEFAULT NULL,
  `group` varchar(50) DEFAULT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`),
  KEY `idx-settings-key` (`key`),
  KEY `idx-settings-group` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Records of settings
-- ----------------------------
INSERT INTO `settings` VALUES 
(1, 'site_name_en', 'Modern Coffee Shop', 'Site name in English', 'general', UNIX_TIMESTAMP()),
(2, 'site_name_uz', 'Zamonaviy Kofe Shop', 'Site name in Uzbek', 'general', UNIX_TIMESTAMP()),
(3, 'site_name_ru', 'Современная Кофейня', 'Site name in Russian', 'general', UNIX_TIMESTAMP()),
(4, 'delivery_fee', '5000', 'Delivery fee', 'delivery', UNIX_TIMESTAMP()),
(5, 'min_order_amount', '20000', 'Minimum order amount', 'delivery', UNIX_TIMESTAMP()),
(6, 'free_delivery_above', '100000', 'Free delivery above this amount', 'delivery', UNIX_TIMESTAMP()),
(7, 'phone', '+998 90 123 45 67', 'Contact phone', 'contact', UNIX_TIMESTAMP()),
(8, 'email', 'info@coffeeshop.uz', 'Contact email', 'contact', UNIX_TIMESTAMP()),
(9, 'address_en', 'Tashkent, Uzbekistan', 'Address in English', 'contact', UNIX_TIMESTAMP()),
(10, 'address_uz', 'Toshkent, O\'zbekiston', 'Address in Uzbek', 'contact', UNIX_TIMESTAMP()),
(11, 'address_ru', 'Ташкент, Узбекистан', 'Address in Russian', 'contact', UNIX_TIMESTAMP());

-- ----------------------------
-- Table structure for cart
-- ----------------------------
DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_size_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `price` decimal(10,2) NOT NULL,
  `created_at` int(11) NOT NULL,
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-cart-session_id` (`session_id`),
  KEY `idx-cart-product_id` (`product_id`),
  CONSTRAINT `fk-cart-product_id` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
