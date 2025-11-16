<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%project_images}}`.
 */
class m240116_000002_create_project_images_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%project_images}}', [
            'id' => $this->primaryKey(),
            'project_id' => $this->integer()->notNull(),
            'image_path' => $this->string(500)->notNull(),
            'alt_text' => $this->string(255),
            'sort_order' => $this->integer()->defaultValue(0),
            'created_at' => $this->integer(),
        ]);

        $this->createIndex('idx-project_images-project_id', '{{%project_images}}', 'project_id');
        $this->addForeignKey(
            'fk-project_images-project_id',
            '{{%project_images}}',
            'project_id',
            '{{%projects}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-project_images-project_id', '{{%project_images}}');
        $this->dropTable('{{%project_images}}');
    }
}

