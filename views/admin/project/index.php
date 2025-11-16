<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\LinkPager;

$this->title = 'Projects';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.table-responsive {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.btn-create {
    background: #2A6C96;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-create:hover {
    background: #244d6e;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-sm {
    padding: 5px 12px;
    font-size: 13px;
    border-radius: 5px;
}
CSS
);

?>

<div class="page-header">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= Html::a('<i class="fas fa-plus"></i> Create Project', ['create'], ['class' => 'btn-create']) ?>
</div>

<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'main_image',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->main_image) {
                        return Html::img(Yii::$app->request->baseUrl . $model->main_image, [
                            'style' => 'width: 80px; height: 60px; object-fit: cover; border-radius: 5px;'
                        ]);
                    }
                    return '<span class="text-muted">No image</span>';
                },
                'contentOptions' => ['style' => 'width: 100px;'],
            ],
            'title',
            'slug',
            [
                'attribute' => 'location',
                'value' => function ($model) {
                    return $model->location ?: '<span class="text-muted">N/A</span>';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'status',
                'value' => function ($model) {
                    return $model->status === 'published' 
                        ? '<span class="badge bg-success">Published</span>'
                        : '<span class="badge bg-secondary">Draft</span>';
                },
                'format' => 'raw',
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return $model->created_at ? date('Y-m-d H:i', $model->created_at) : '-';
                },
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'header' => 'Actions',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model) {
                        return Html::a('<i class="fas fa-eye"></i>', $url, [
                            'class' => 'btn btn-sm btn-info',
                            'title' => 'View',
                        ]);
                    },
                    'update' => function ($url, $model) {
                        return Html::a('<i class="fas fa-edit"></i>', $url, [
                            'class' => 'btn btn-sm btn-primary',
                            'title' => 'Update',
                        ]);
                    },
                    'delete' => function ($url, $model) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'class' => 'btn btn-sm btn-danger',
                            'title' => 'Delete',
                            'data-confirm' => 'Are you sure you want to delete this project?',
                            'data-method' => 'post',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
</div>

