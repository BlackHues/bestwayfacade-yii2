<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "products".
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $short_description
 * @property string|null $cover_image
 * @property string|null $category
 * @property string $status
 * @property int $sort_order
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property ProductImage[] $productImages
 * @property ProductFeature[] $productFeatures
 */
class Product extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%products}}';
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
            [['name'], 'required', 'message' => 'Product name is required.'],
            [['slug'], 'string', 'max' => 255],
            [['slug'], 'unique', 'message' => 'This slug is already taken.'],
            [['description', 'short_description'], 'string'],
            [['sort_order', 'created_at', 'updated_at'], 'integer'],
            [['name', 'cover_image', 'category'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 50],
            [['status'], 'default', 'value' => 'published'],
            [['sort_order'], 'default', 'value' => 0],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'description' => 'Description',
            'short_description' => 'Short Description',
            'cover_image' => 'Cover Image',
            'category' => 'Category',
            'status' => 'Status',
            'sort_order' => 'Sort Order',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[ProductImages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductImages()
    {
        return $this->hasMany(ProductImage::class, ['product_id' => 'id'])
            ->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * Gets query for [[ProductFeatures]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProductFeatures()
    {
        return $this->hasMany(ProductFeature::class, ['product_id' => 'id'])
            ->orderBy(['sort_order' => SORT_ASC]);
    }

    /**
     * Get cover image URL
     */
    public function getCoverImageUrl()
    {
        return $this->cover_image ? Yii::$app->request->baseUrl . $this->cover_image : null;
    }

    /**
     * Get all published products
     */
    public static function getPublished()
    {
        return static::find()
            ->where(['status' => 'published'])
            ->orderBy(['sort_order' => SORT_ASC, 'created_at' => SORT_DESC])
            ->all();
    }

    /**
     * Get products by category
     */
    public static function getByCategory($category)
    {
        return static::find()
            ->where(['status' => 'published', 'category' => $category])
            ->orderBy(['sort_order' => SORT_ASC])
            ->all();
    }

    /**
     * Get product by slug
     */
    public static function findBySlug($slug)
    {
        return static::findOne(['slug' => $slug, 'status' => 'published']);
    }
}

