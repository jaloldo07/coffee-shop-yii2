<?php

use yii\db\Migration;

class m250101_000011_create_cart_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%cart}}', [
            'id' => $this->primaryKey(),
            'session_id' => $this->string(100)->notNull(),
            'product_id' => $this->integer()->notNull(),
            'product_size_id' => $this->integer(),
            'quantity' => $this->integer()->notNull()->defaultValue(1),
            'price' => $this->decimal(10, 2)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-cart-session_id', '{{%cart}}', 'session_id');
        $this->createIndex('idx-cart-product_id', '{{%cart}}', 'product_id');
        
        $this->addForeignKey(
            'fk-cart-product_id',
            '{{%cart}}',
            'product_id',
            '{{%product}}',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-cart-product_id', '{{%cart}}');
        $this->dropTable('{{%cart}}');
    }
}
