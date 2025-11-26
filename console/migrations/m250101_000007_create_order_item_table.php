<?php

use yii\db\Migration;

class m250101_000007_create_order_item_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%order_item}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'product_size_id' => $this->integer(),
            'product_name' => $this->string()->notNull(),
            'product_size_name' => $this->string(),
            'price' => $this->decimal(10, 2)->notNull(),
            'quantity' => $this->integer()->notNull(),
            'subtotal' => $this->decimal(10, 2)->notNull(),
        ]);

        $this->createIndex('idx-order_item-order_id', '{{%order_item}}', 'order_id');
        $this->createIndex('idx-order_item-product_id', '{{%order_item}}', 'product_id');
        
        $this->addForeignKey(
            'fk-order_item-order_id',
            '{{%order_item}}',
            'order_id',
            '{{%order}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-order_item-product_id',
            '{{%order_item}}',
            'product_id',
            '{{%product}}',
            'id',
            'RESTRICT'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-order_item-order_id', '{{%order_item}}');
        $this->dropForeignKey('fk-order_item-product_id', '{{%order_item}}');
        $this->dropTable('{{%order_item}}');
    }
}
