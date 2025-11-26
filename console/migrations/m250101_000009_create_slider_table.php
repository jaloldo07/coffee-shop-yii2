<?php

use yii\db\Migration;

class m250101_000009_create_slider_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%slider}}', [
            'id' => $this->primaryKey(),
            'title_en' => $this->string()->notNull(),
            'title_uz' => $this->string()->notNull(),
            'title_ru' => $this->string()->notNull(),
            'subtitle_en' => $this->string(),
            'subtitle_uz' => $this->string(),
            'subtitle_ru' => $this->string(),
            'image' => $this->string()->notNull(),
            'button_text_en' => $this->string(),
            'button_text_uz' => $this->string(),
            'button_text_ru' => $this->string(),
            'button_link' => $this->string(),
            'sort_order' => $this->integer()->defaultValue(0),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-slider-status', '{{%slider}}', 'status');
        $this->createIndex('idx-slider-sort_order', '{{%slider}}', 'sort_order');
    }

    public function safeDown()
    {
        $this->dropTable('{{%slider}}');
    }
}
