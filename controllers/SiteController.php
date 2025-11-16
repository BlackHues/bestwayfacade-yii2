<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function init()
    {
        parent::init();
        $this->layout = 'main';
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Handle newsletter subscription
     *
     * @return Response
     */
    public function actionNewsletter()
    {
        if (Yii::$app->request->isPost) {
            $email = Yii::$app->request->post('email');
            
            if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                // Here you can save to database or send email
                // For now, just show success message
                Yii::$app->session->setFlash('newsletter_success', 'Thank you for subscribing to our newsletter!');
            } else {
                Yii::$app->session->setFlash('newsletter_error', 'Please enter a valid email address.');
            }
        }
        
        return $this->redirect(Yii::$app->request->referrer ?: ['/site/index']);
    }
}

