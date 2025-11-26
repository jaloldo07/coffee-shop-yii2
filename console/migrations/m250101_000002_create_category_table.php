<?php

use yii\db\Migration;

class m250101_000002_create_category_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%category}}', [
            'id' => $this->primaryKey(),
            'name_en' => $this->string()->notNull(),
            'name_uz' => $this->string()->notNull(),
            'name_ru' => $this->string()->notNull(),
            'slug' => $this->string()->notNull()->unique(),
            'description_en' => $this->text(),
            'description_uz' => $this->text(),
            'description_ru' => $this->text(),
            'image' => $this->string(),
            'sort_order' => $this->integer()->defaultValue(0),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-category-status', '{{%category}}', 'status');
        $this->createIndex('idx-category-slug', '{{%category}}', 'slug');

        // Insert default categories
        $categories = [
            [
                'name_en' => 'Coffee',
                'name_uz' => 'Kofe',
                'name_ru' => 'Кофе',
                'slug' => 'coffee',
                'description_en' => 'Hot and cold coffee drinks',
                'description_uz' => 'Issiq va sovuq kofe ichimliklar',
                'description_ru' => 'Горячий и холодный кофе',
                'sort_order' => 1,
                'status' => 1,
                'created_at' => time(),
                'updated_at' => time(),
            ],
            [
                'name_en' => 'Desserts',
                'name_uz' => 'Shirinliklar',
                'name_ru' => 'Десерты',
                'slug' => 'desserts',
                'description_en' => 'Cakes, pastries, cookies and more',
                'description_uz' => 'Tortlar, pishiriqlar, pechenye va boshqalar',
                'description_ru' => 'Торты, выпечка, печенье и многое другое',
                'sort_order' => 2,
                'status' => 1,
                'created_at' => time(),
                'updated_at' => time(),
            ],
            [
                'name_en' => 'Juices',
                'name_uz' => 'Sharbatlar',
                'name_ru' => 'Соки',
                'slug' => 'juices',
                'description_en' => 'Fresh juices and healthy drinks',
                'description_uz' => 'Yangi sharbatlar va sog\'lom ichimliklar',
                'description_ru' => 'Свежие соки и полезные напитки',
                'sort_order' => 3,
                'status' => 1,
                'created_at' => time(),
                'updated_at' => time(),
            ],
        ];

        foreach ($categories as $category) {
            $this->insert('{{%category}}', $category);
        }
    }

    public function safeDown()
    {
        $this->dropTable('{{%category}}');
    }
}
