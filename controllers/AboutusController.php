<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

class AboutusController extends Controller
{
    /**
     * Displays about us page.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}

