<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "project_images".
 *
 * @property int $id
 * @property int $project_id
 * @property string $image_path
 * @property string|null $alt_text
 * @property int $sort_order
 * @property int|null $created_at
 *
 * @property Project $project
 */
class ProjectImage extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%project_images}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['project_id', 'image_path'], 'required'],
            [['project_id', 'sort_order', 'created_at'], 'integer'],
            [['image_path', 'alt_text'], 'string', 'max' => 255],
            [['project_id'], 'exist', 'skipOnError' => true, 'targetClass' => Project::class, 'targetAttribute' => ['project_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'project_id' => 'Project ID',
            'image_path' => 'Image Path',
            'alt_text' => 'Alt Text',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Project]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, ['id' => 'project_id']);
    }

    /**
     * Get image URL
     */
    public function getImageUrl()
    {
        return $this->image_path ? Yii::$app->request->baseUrl . $this->image_path : null;
    }
}

