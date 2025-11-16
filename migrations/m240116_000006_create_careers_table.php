<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%careers}}`.
 */
class m240116_000006_create_careers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%careers}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'requirements' => $this->text(),
            'location' => $this->string(255),
            'experience_required' => $this->string(100),
            'icon' => $this->string(100),
            'status' => $this->string(50)->defaultValue('published'),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-careers-status', '{{%careers}}', 'status');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%careers}}');
    }
}

