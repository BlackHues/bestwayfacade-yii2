<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Career;

class CareersController extends Controller
{
    /**
     * Displays careers page.
     *
     * @return string
     */
    public function actionIndex()
    {
        $careers = Career::getPublished();
        
        return $this->render('index', [
            'careers' => $careers,
        ]);
    }
}

