<?php

use yii\db\Migration;

class m250101_000003_create_product_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%product}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'name_en' => $this->string()->notNull(),
            'name_uz' => $this->string()->notNull(),
            'name_ru' => $this->string()->notNull(),
            'slug' => $this->string()->notNull()->unique(),
            'description_en' => $this->text(),
            'description_uz' => $this->text(),
            'description_ru' => $this->text(),
            'nutrition_info_en' => $this->text(),
            'nutrition_info_uz' => $this->text(),
            'nutrition_info_ru' => $this->text(),
            'image' => $this->string(),
            'price' => $this->decimal(10, 2)->notNull(),
            'discount_price' => $this->decimal(10, 2),
            'is_featured' => $this->boolean()->defaultValue(false),
            'view_count' => $this->integer()->defaultValue(0),
            'status' => $this->smallInteger()->defaultValue(1),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-product-category_id', '{{%product}}', 'category_id');
        $this->createIndex('idx-product-status', '{{%product}}', 'status');
        $this->createIndex('idx-product-is_featured', '{{%product}}', 'is_featured');
        $this->createIndex('idx-product-slug', '{{%product}}', 'slug');

        $this->addForeignKey(
            'fk-product-category_id',
            '{{%product}}',
            'category_id',
            '{{%category}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-product-category_id', '{{%product}}');
        $this->dropTable('{{%product}}');
    }
}
