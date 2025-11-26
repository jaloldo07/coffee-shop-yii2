<?php

use yii\db\Migration;

class m250101_000006_create_order_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%order}}', [
            'id' => $this->primaryKey(),
            'order_number' => $this->string(20)->notNull()->unique(),
            'customer_name' => $this->string()->notNull(),
            'customer_phone' => $this->string()->notNull(),
            'customer_email' => $this->string(),
            'delivery_address' => $this->text()->notNull(),
            'delivery_city' => $this->string(),
            'delivery_zone' => $this->string(),
            'payment_method' => $this->string(20)->notNull(), // cash, online
            'payment_status' => $this->string(20)->notNull()->defaultValue('pending'), // pending, paid, failed
            'subtotal' => $this->decimal(10, 2)->notNull(),
            'delivery_fee' => $this->decimal(10, 2)->defaultValue(0),
            'discount_amount' => $this->decimal(10, 2)->defaultValue(0),
            'total_amount' => $this->decimal(10, 2)->notNull(),
            'status' => $this->string(20)->notNull()->defaultValue('pending'), // pending, accepted, preparing, on_way, delivered, cancelled
            'notes' => $this->text(),
            'admin_notes' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-order-order_number', '{{%order}}', 'order_number');
        $this->createIndex('idx-order-status', '{{%order}}', 'status');
        $this->createIndex('idx-order-created_at', '{{%order}}', 'created_at');
    }

    public function safeDown()
    {
        $this->dropTable('{{%order}}');
    }
}
