<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Project;

class ProjectsController extends Controller
{
    /**
     * Displays projects page.
     *
     * @return string
     */
    public function actionIndex()
    {
        $projects = Project::getPublished();
        
        return $this->render('index', [
            'projects' => $projects,
        ]);
    }
}

