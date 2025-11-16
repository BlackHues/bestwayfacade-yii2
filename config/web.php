<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'bestway-facade',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'layout' => 'main',
    'components' => [
        'request' => [
            'cookieValidationKey' => 'your-cookie-validation-key-here-change-in-production',
            'baseUrl' => '',
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@app/views' => '@app/views',
                ],
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.gmail.com',
                'username' => 'arjunh2194@gmail.com',
                'password' => 'even ayae yrim loki',
                'port' => '587',
                'encryption' => 'tls',
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'aboutus' => 'aboutus/index',
                'our-products' => 'our-products/index',
                'our-products/category/<category:\w+>' => 'our-products/category',
                'projects' => 'projects/index',
                'contactus' => 'contactus/index',
                'contactus/contact' => 'contactus/contact',
                'careers' => 'careers/index',
                'our-division' => 'our-division/index',
                'admin' => 'admin/dashboard',
                'admin/login' => 'admin/login',
                'admin/logout' => 'admin/logout',
                'admin/dashboard' => 'admin/dashboard',
                'admin/project/<action:\w+>' => 'admin/project/<action>',
                'admin/project/manage-images/<id:\d+>' => 'admin/project/manage-images',
                'admin/product/<action:\w+>' => 'admin/product/<action>',
                'admin/product/manage-images/<id:\d+>' => 'admin/product/manage-images',
                'admin/product/manage-features/<id:\d+>' => 'admin/product/manage-features',
                'admin/career/<action:\w+>' => 'admin/career/<action>',
            ],
        ],
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'sourcePath' => null,
                    'js' => ['https://code.jquery.com/jquery-3.6.0.min.js']
                ],
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;

