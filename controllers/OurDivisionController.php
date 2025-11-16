<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;

class OurDivisionController extends Controller
{
    /**
     * Displays our division page.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }
}

