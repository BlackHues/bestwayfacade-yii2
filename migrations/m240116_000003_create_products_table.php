<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%products}}`.
 */
class m240116_000003_create_products_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%products}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull()->unique(),
            'description' => $this->text(),
            'short_description' => $this->string(500),
            'cover_image' => $this->string(500),
            'category' => $this->string(100),
            'status' => $this->string(50)->defaultValue('published'),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-products-slug', '{{%products}}', 'slug');
        $this->createIndex('idx-products-category', '{{%products}}', 'category');
        $this->createIndex('idx-products-status', '{{%products}}', 'status');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%products}}');
    }
}

