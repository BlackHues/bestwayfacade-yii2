<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use app\models\ContactForm;

class ContactusController extends Controller
{
    /**
     * Displays contact us page and handles submissions.
     *
     * @return string|Response
     */
    public function actionIndex()
    {
        $model = new ContactForm();
        $model->form_token = ContactForm::generateFormToken();
        $humanQuestion = ContactForm::generateHumanChallenge();

        return $this->render('index', [
            'model' => $model,
            'humanQuestion' => $humanQuestion,
        ]);
    }

    /**
     * Handle contact form submission with rate limiting and anti-spam validation.
     *
     * @return string|Response
     */
    public function actionContact()
    {
        $model = new ContactForm();

        if (!Yii::$app->request->isPost) {
            return $this->redirect(['index']);
        }

        // Per-IP rate limiting: max 3 submissions per 15 minutes
        $ip = Yii::$app->request->userIP ?: 'unknown';
        $rateKey = 'contact_rate_' . md5($ip);
        $attempts = (int)Yii::$app->cache->get($rateKey);

        if ($attempts >= 3) {
            Yii::$app->session->setFlash('error', 'Too many submissions from your network. Please wait 15 minutes or call us directly at +971 6530 0340.');
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post())) {
            // Silently reject honeypot bots without tipping them off
            if (!empty($model->website)) {
                Yii::$app->session->setFlash('success', 'Thank you! Your inquiry has been received.');
                return $this->redirect(['index']);
            }

            if ($model->contact(Yii::$app->params['adminEmail'])) {
                Yii::$app->cache->set($rateKey, $attempts + 1, 900);
                Yii::$app->session->setFlash('success', 'Thank you! Your project inquiry has been sent. Our team will get back to you shortly.');
                return $this->redirect(['index']);
            }
        }

        // Validation failed — regenerate challenge & token and show exact field errors
        $model->human_answer = '';
        $model->form_token = ContactForm::generateFormToken();
        $humanQuestion = ContactForm::generateHumanChallenge();

        Yii::$app->session->setFlash('error', 'Please review the highlighted fields and complete the human verification.');

        return $this->render('index', [
            'model' => $model,
            'humanQuestion' => $humanQuestion,
        ]);
    }
}
