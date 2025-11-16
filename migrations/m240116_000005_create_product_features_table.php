<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%product_features}}`.
 */
class m240116_000005_create_product_features_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%product_features}}', [
            'id' => $this->primaryKey(),
            'product_id' => $this->integer()->notNull(),
            'icon' => $this->string(100),
            'title' => $this->string(255)->notNull(),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
        ]);

        $this->createIndex('idx-product_features-product_id', '{{%product_features}}', 'product_id');
        $this->addForeignKey(
            'fk-product_features-product_id',
            '{{%product_features}}',
            'product_id',
            '{{%products}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-product_features-product_id', '{{%product_features}}');
        $this->dropTable('{{%product_features}}');
    }
}

