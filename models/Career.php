<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "careers".
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $requirements
 * @property string|null $location
 * @property string|null $experience_required
 * @property string|null $icon
 * @property string $status
 * @property int $sort_order
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class Career extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%careers}}';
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
            [['title'], 'required'],
            [['description', 'requirements'], 'string'],
            [['sort_order', 'created_at', 'updated_at'], 'integer'],
            [['title', 'location', 'experience_required', 'icon'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 50],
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
            'description' => 'Description',
            'requirements' => 'Requirements',
            'location' => 'Location',
            'experience_required' => 'Experience Required',
            'icon' => 'Icon',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Get all published careers
     */
    public static function getPublished()
    {
        return static::find()
            ->where(['status' => 'published'])
            ->orderBy(['sort_order' => SORT_ASC, 'created_at' => SORT_DESC])
            ->all();
    }
}

