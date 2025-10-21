<?php

namespace app\controllers;

use Yii;
use app\models\Subscription;
use app\models\Author;
use yii\web\Controller;
use yii\filters\AccessControl;

class SubscriptionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['create'],
                        'roles' => ['?'],
                    ],
                ],
            ],
        ];
    }

    public function actionCreate()
    {
        $model = new Subscription();
        $authors = Author::find()->select(['id', 'full_name'])->asArray()->all();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', 'Subscribed successfully.');
                return $this->redirect(['/site/index']);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $authors,
        ]);
    }

}