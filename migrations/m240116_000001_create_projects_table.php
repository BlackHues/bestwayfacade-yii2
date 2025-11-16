<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%projects}}`.
 */
class m240116_000001_create_projects_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%projects}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull()->unique(),
            'subtitle' => $this->string(255),
            'description' => $this->text(),
            'location' => $this->string(255),
            'project_type' => $this->string(100),
            'main_image' => $this->string(500),
            'status' => $this->string(50)->defaultValue('published'),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->createIndex('idx-projects-slug', '{{%projects}}', 'slug');
        $this->createIndex('idx-projects-status', '{{%projects}}', 'status');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%projects}}');
    }
}

