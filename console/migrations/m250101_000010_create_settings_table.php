<?php

use yii\db\Migration;

class m250101_000010_create_settings_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%settings}}', [
            'id' => $this->primaryKey(),
            'key' => $this->string(100)->notNull()->unique(),
            'value' => $this->text(),
            'description' => $this->string(),
            'group' => $this->string(50),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-settings-key', '{{%settings}}', 'key');
        $this->createIndex('idx-settings-group', '{{%settings}}', 'group');

        // Insert default settings
        $settings = [
            ['key' => 'site_name_en', 'value' => 'Modern Coffee Shop', 'description' => 'Site name in English', 'group' => 'general'],
            ['key' => 'site_name_uz', 'value' => 'Zamonaviy Kofe Shop', 'description' => 'Site name in Uzbek', 'group' => 'general'],
            ['key' => 'site_name_ru', 'value' => 'Современная Кофейня', 'description' => 'Site name in Russian', 'group' => 'general'],
            ['key' => 'delivery_fee', 'value' => '5000', 'description' => 'Delivery fee', 'group' => 'delivery'],
            ['key' => 'min_order_amount', 'value' => '20000', 'description' => 'Minimum order amount', 'group' => 'delivery'],
            ['key' => 'free_delivery_above', 'value' => '100000', 'description' => 'Free delivery above this amount', 'group' => 'delivery'],
            ['key' => 'phone', 'value' => '+998 90 123 45 67', 'description' => 'Contact phone', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'info@coffeeshop.uz', 'description' => 'Contact email', 'group' => 'contact'],
            ['key' => 'address_en', 'value' => 'Tashkent, Uzbekistan', 'description' => 'Address in English', 'group' => 'contact'],
            ['key' => 'address_uz', 'value' => 'Toshkent, O\'zbekiston', 'description' => 'Address in Uzbek', 'group' => 'contact'],
            ['key' => 'address_ru', 'value' => 'Ташкент, Узбекистан', 'description' => 'Address in Russian', 'group' => 'contact'],
        ];

        foreach ($settings as $setting) {
            $setting['updated_at'] = time();
            $this->insert('{{%settings}}', $setting);
        }
    }

    public function safeDown()
    {
        $this->dropTable('{{%settings}}');
    }
}
