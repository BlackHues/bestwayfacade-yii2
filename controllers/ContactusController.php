<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\ContactForm;

class ContactusController extends Controller
{
    /**
     * Displays contact us page.
     *
     * @return string|Response
     */
    public function actionIndex()
    {
        $model = new ContactForm();
        
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        
        return $this->render('index', [
            'model' => $model,
        ]);
    }

    /**
     * Handle contact form submission
     *
     * @return Response
     */
    public function actionContact()
    {
        $model = new ContactForm();
        
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('success', 'Your message has been sent successfully!');
            return $this->redirect(['our-products/index']);
        } else {
            Yii::$app->session->setFlash('error', 'Message could not be sent. Please try again.');
            return $this->redirect(['index']);
        }
    }
}

