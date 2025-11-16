<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\helpers\Url;

/**
 * This is the model class for table "projects".
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $subtitle
 * @property string|null $description
 * @property string|null $location
 * @property string|null $project_type
 * @property string|null $main_image
 * @property string $status
 * @property int $sort_order
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property ProjectImage[] $projectImages
 */
class Project extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%projects}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'slug'], 'required'],
            [['description'], 'string'],
            [['sort_order', 'created_at', 'updated_at'], 'integer'],
            [['title', 'slug', 'subtitle', 'location', 'project_type', 'main_image'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 50],
            [['slug'], 'unique'],
            [['status'], 'default', 'value' => 'published'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'subtitle' => 'Subtitle',
            'description' => 'Description',
            'location' => 'Location',
            'project_type' => 'Project Type',
            'main_image' => 'Main Image',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ProjectImages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectImages()
    {
        return $this->hasMany(ProjectImage::class, ['project_id' => 'id'])
            ->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * Get main image URL
     */
    public function getMainImageUrl()
    {
        return $this->main_image ? Yii::$app->request->baseUrl . $this->main_image : null;
    }

    /**
     * Get all published projects
     */
    public static function getPublished()
    {
        return static::find()
            ->where(['status' => 'published'])
            ->orderBy(['sort_order' => SORT_ASC, 'created_at' => SORT_DESC])
            ->all();
    }
}

