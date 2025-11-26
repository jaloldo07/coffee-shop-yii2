<?php

use yii\db\Migration;

class m250101_000008_create_promotion_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%promotion}}', [
            'id' => $this->primaryKey(),
            'title_en' => $this->string()->notNull(),
            'title_uz' => $this->string()->notNull(),
            'title_ru' => $this->string()->notNull(),
            'description_en' => $this->text(),
            'description_uz' => $this->text(),
            'description_ru' => $this->text(),
            'image' => $this->string(),
            'discount_type' => $this->string(20)->notNull(), // percentage, fixed
            'discount_value' => $this->decimal(10, 2)->notNull(),
            'min_order_amount' => $this->decimal(10, 2),
            'start_date' => $this->integer()->notNull(),
            'end_date' => $this->integer()->notNull(),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-promotion-status', '{{%promotion}}', 'status');
        $this->createIndex('idx-promotion-dates', '{{%promotion}}', ['start_date', 'end_date']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%promotion}}');
    }
}
