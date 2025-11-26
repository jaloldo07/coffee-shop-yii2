<?php

use yii\db\Migration;

class m250101_000005_create_product_gallery_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%product_gallery}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'image' => $this->string()->notNull(),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-product_gallery-product_id', '{{%product_gallery}}', 'product_id');
        
        $this->addForeignKey(
            'fk-product_gallery-product_id',
            '{{%product_gallery}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-product_gallery-product_id', '{{%product_gallery}}');
        $this->dropTable('{{%product_gallery}}');
    }
}
