<?php

use yii\db\Migration;

class m250101_000004_create_product_size_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%product_size}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'size_name_en' => $this->string()->notNull(),
            'size_name_uz' => $this->string()->notNull(),
            'size_name_ru' => $this->string()->notNull(),
            'size_value' => $this->string()->notNull(), // e.g., "250ml", "500ml", "Small", "Large"
            'price' => $this->decimal(10, 2)->notNull(),
            'sort_order' => $this->integer()->defaultValue(0),
            'status' => $this->smallInteger()->defaultValue(1),
        ]);

        $this->createIndex('idx-product_size-product_id', '{{%product_size}}', 'product_id');
        
        $this->addForeignKey(
            'fk-product_size-product_id',
            '{{%product_size}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-product_size-product_id', '{{%product_size}}');
        $this->dropTable('{{%product_size}}');
    }
}
