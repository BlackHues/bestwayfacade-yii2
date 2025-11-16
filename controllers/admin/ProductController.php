<?php

namespace app\controllers\admin;

use Yii;
use app\models\Product;
use app\models\ProductImage;
use app\models\ProductFeature;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;

/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    
    public function init()
    {
        parent::init();
        $this->layout = 'admin';
    }

    /**
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Product::find()->orderBy(['sort_order' => SORT_ASC, 'created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Product model.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Product();

        if ($model->load(Yii::$app->request->post())) {
            // Generate slug from name if empty
            if (empty($model->slug)) {
                if (!empty($model->name)) {
                    $baseSlug = \yii\helpers\Inflector::slug($model->name);
                    if (empty($baseSlug)) {
                        $baseSlug = 'product-' . time();
                    }
                    $slug = $baseSlug;
                    $counter = 1;
                    while (Product::find()->where(['slug' => $slug])->exists()) {
                        $slug = $baseSlug . '-' . $counter;
                        $counter++;
                    }
                    $model->slug = $slug;
                }
            } else {
                // Check if slug already exists (excluding current product)
                if (Product::find()->where(['slug' => $model->slug])->exists()) {
                    Yii::$app->session->setFlash('error', 'This slug is already taken. Please use a different one.');
                    return $this->render('create', ['model' => $model]);
                }
            }
            
            // Handle image upload
            $image = UploadedFile::getInstance($model, 'cover_image');
            if ($image) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/our-products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $fileName = uniqid() . '.' . $image->extension;
                $filePath = $uploadPath . $fileName;
                if ($image->saveAs($filePath)) {
                    $model->cover_image = '/assets/our-products/' . $fileName;
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to upload image.');
                }
            }

            // Save model
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Product created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                // Log errors for debugging
                Yii::error('Product save failed: ' . print_r($model->errors, true));
                Yii::$app->session->setFlash('error', 'Failed to create product. Please check the form for errors.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Product model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->cover_image;

        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'cover_image');
            if ($image) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/our-products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $fileName = uniqid() . '.' . $image->extension;
                $filePath = $uploadPath . $fileName;
                if ($image->saveAs($filePath)) {
                    if ($oldImage && file_exists(Yii::getAlias('@webroot') . $oldImage)) {
                        @unlink(Yii::getAlias('@webroot') . $oldImage);
                    }
                    $model->cover_image = '/assets/our-products/' . $fileName;
                }
            } else {
                $model->cover_image = $oldImage;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Product updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Manage product images
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionManageImages($id)
    {
        $model = $this->findModel($id);
        
        if (Yii::$app->request->post()) {
            // Handle bulk image upload
            $images = UploadedFile::getInstancesByName('images');
            $uploadedCount = 0;
            $failedCount = 0;
            
            if (!empty($images)) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/our-products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                $maxOrder = \app\models\ProductImage::find()->where(['product_id' => $model->id])->max('sort_order');
                $currentOrder = $maxOrder ? $maxOrder + 1 : 0;
                
                foreach ($images as $image) {
                    $fileName = uniqid() . '.' . $image->extension;
                    $filePath = $uploadPath . $fileName;
                    
                    if ($image->saveAs($filePath)) {
                        $productImage = new \app\models\ProductImage();
                        $productImage->product_id = $model->id;
                        $productImage->image_path = '/assets/our-products/' . $fileName;
                        $productImage->alt_text = $model->name;
                        $productImage->sort_order = $currentOrder;
                        $productImage->created_at = time();
                        
                        if ($productImage->save()) {
                            $uploadedCount++;
                            $currentOrder++;
                        } else {
                            $failedCount++;
                            // Delete uploaded file if save failed
                            @unlink($filePath);
                        }
                    } else {
                        $failedCount++;
                    }
                }
                
                if ($uploadedCount > 0) {
                    $message = $uploadedCount . ' image(s) uploaded successfully.';
                    if ($failedCount > 0) {
                        $message .= ' ' . $failedCount . ' image(s) failed to upload.';
                    }
                    Yii::$app->session->setFlash('success', $message);
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to upload images. Please try again.');
                }
                
                if ($uploadedCount > 0 || $failedCount > 0) {
                    return $this->refresh();
                }
            }
            
            // Fallback: Handle single image upload (for backward compatibility)
            $image = UploadedFile::getInstanceByName('image');
            if ($image) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/our-products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $fileName = uniqid() . '.' . $image->extension;
                $filePath = $uploadPath . $fileName;
                if ($image->saveAs($filePath)) {
                    $productImage = new \app\models\ProductImage();
                    $productImage->product_id = $model->id;
                    $productImage->image_path = '/assets/our-products/' . $fileName;
                    $productImage->alt_text = $model->name;
                    $maxOrder = \app\models\ProductImage::find()->where(['product_id' => $model->id])->max('sort_order');
                    $productImage->sort_order = $maxOrder ? $maxOrder + 1 : 0;
                    $productImage->created_at = time();
                    if ($productImage->save()) {
                        Yii::$app->session->setFlash('success', 'Image added successfully.');
                        return $this->refresh();
                    }
                }
            }
            
            // Handle delete
            $deleteId = Yii::$app->request->post('delete_id');
            if ($deleteId) {
                $img = \app\models\ProductImage::findOne($deleteId);
                if ($img && $img->product_id == $model->id) {
                    if ($img->image_path && file_exists(Yii::getAlias('@webroot') . $img->image_path)) {
                        @unlink(Yii::getAlias('@webroot') . $img->image_path);
                    }
                    $img->delete();
                    Yii::$app->session->setFlash('success', 'Image deleted successfully.');
                    return $this->refresh();
                }
            }
        }
        
        return $this->render('manage-images', [
            'model' => $model,
        ]);
    }
    
    /**
     * Manage product features
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionManageFeatures($id)
    {
        $model = $this->findModel($id);
        $feature = new \app\models\ProductFeature();
        
        if ($feature->load(Yii::$app->request->post())) {
            $feature->product_id = $model->id;
            $maxOrder = \app\models\ProductFeature::find()->where(['product_id' => $model->id])->max('sort_order');
            $feature->sort_order = $maxOrder ? $maxOrder + 1 : 0;
            $feature->created_at = time();
            if ($feature->save()) {
                Yii::$app->session->setFlash('success', 'Feature added successfully.');
                $feature = new \app\models\ProductFeature(); // Reset form
            }
        }
        
        // Handle delete
        $deleteId = Yii::$app->request->get('delete');
        if ($deleteId) {
            $feat = \app\models\ProductFeature::findOne($deleteId);
            if ($feat && $feat->product_id == $model->id) {
                $feat->delete();
                Yii::$app->session->setFlash('success', 'Feature deleted successfully.');
                return $this->redirect(['manage-features', 'id' => $model->id]);
            }
        }
        
        return $this->render('manage-features', [
            'model' => $model,
            'feature' => $feature,
        ]);
    }

    /**
     * Deletes an existing Product model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if ($model->cover_image && file_exists(Yii::getAlias('@webroot') . $model->cover_image)) {
            @unlink(Yii::getAlias('@webroot') . $model->cover_image);
        }
        
        // Delete all product images
        foreach ($model->productImages as $image) {
            if ($image->image_path && file_exists(Yii::getAlias('@webroot') . $image->image_path)) {
                @unlink(Yii::getAlias('@webroot') . $image->image_path);
            }
        }
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Product deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the Product model based on its primary key value.
     * @param integer $id
     * @return Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

