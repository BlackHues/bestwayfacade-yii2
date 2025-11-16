<?php

namespace app\controllers\admin;

use Yii;
use app\models\Project;
use app\models\ProjectImage;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;

/**
 * ProjectController implements the CRUD actions for Project model.
 */
class ProjectController extends Controller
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
                        'roles' => ['@'], // Only logged-in users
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
     * Lists all Project models.
     * @return mixed
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Project::find()->orderBy(['sort_order' => SORT_ASC, 'created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new Project model.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Project();

        if ($model->load(Yii::$app->request->post())) {
            if (empty($model->slug)) {
                $model->slug = Yii::$app->getSecurity()->generateRandomString(10);
            }
            
            $image = UploadedFile::getInstance($model, 'main_image');
            if ($image) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/projects/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $fileName = uniqid() . '.' . $image->extension;
                $filePath = $uploadPath . $fileName;
                if ($image->saveAs($filePath)) {
                    $model->main_image = '/assets/projects/' . $fileName;
                }
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Project created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Project model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->main_image;

        if ($model->load(Yii::$app->request->post())) {
            $image = UploadedFile::getInstance($model, 'main_image');
            if ($image) {
                $uploadPath = Yii::getAlias('@webroot') . '/assets/projects/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $fileName = uniqid() . '.' . $image->extension;
                $filePath = $uploadPath . $fileName;
                if ($image->saveAs($filePath)) {
                    if ($oldImage && file_exists(Yii::getAlias('@webroot') . $oldImage)) {
                        @unlink(Yii::getAlias('@webroot') . $oldImage);
                    }
                    $model->main_image = '/assets/projects/' . $fileName;
                }
            } else {
                $model->main_image = $oldImage;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Project updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Displays a single Project model.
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
     * Manage project images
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
                $uploadPath = Yii::getAlias('@webroot') . '/assets/projects/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                $maxOrder = \app\models\ProjectImage::find()->where(['project_id' => $model->id])->max('sort_order');
                $currentOrder = $maxOrder ? $maxOrder + 1 : 0;
                
                foreach ($images as $image) {
                    $fileName = uniqid() . '.' . $image->extension;
                    $filePath = $uploadPath . $fileName;
                    
                    if ($image->saveAs($filePath)) {
                        $projectImage = new \app\models\ProjectImage();
                        $projectImage->project_id = $model->id;
                        $projectImage->image_path = '/assets/projects/' . $fileName;
                        $projectImage->alt_text = $model->title;
                        $projectImage->sort_order = $currentOrder;
                        $projectImage->created_at = time();
                        
                        if ($projectImage->save()) {
                            $uploadedCount++;
                            $currentOrder++;
                        } else {
                            $failedCount++;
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
            
            // Handle delete
            $deleteId = Yii::$app->request->post('delete_id');
            if ($deleteId) {
                $img = \app\models\ProjectImage::findOne($deleteId);
                if ($img && $img->project_id == $model->id) {
                    if ($img->image_path && file_exists(Yii::getAlias('@webroot') . $img->image_path)) {
                        @unlink(Yii::getAlias('@webroot') . $img->image_path);
                    }
                    $img->delete();
                    Yii::$app->session->setFlash('success', 'Image deleted successfully.');
                    return $this->redirect(['manage-images', 'id' => $model->id]);
                }
            }
        }
        
        return $this->render('manage-images', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Project model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if ($model->main_image && file_exists(Yii::getAlias('@webroot') . $model->main_image)) {
            @unlink(Yii::getAlias('@webroot') . $model->main_image);
        }
        
        // Delete all project images
        foreach ($model->projectImages as $image) {
            if ($image->image_path && file_exists(Yii::getAlias('@webroot') . $image->image_path)) {
                @unlink(Yii::getAlias('@webroot') . $image->image_path);
            }
        }
        
        $model->delete();
        Yii::$app->session->setFlash('success', 'Project deleted successfully.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the Project model based on its primary key value.
     * @param integer $id
     * @return Project the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Project::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}

