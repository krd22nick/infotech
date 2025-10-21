<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        // добавляем разрешение "viewPost"
        $viewPost = $auth->createPermission('viewPost');
        $viewPost->description = 'View post';
        $auth->add($viewPost);

        // добавляем разрешение "createPost"
        $createPost = $auth->createPermission('createPost');
        $createPost->description = 'Create post';
        $auth->add($createPost);

        // добавляем разрешение "updatePost"
        $updatePost = $auth->createPermission('updatePost');
        $updatePost->description = 'Update post';
        $auth->add($updatePost);

        // добавляем разрешение "removePost"
        $removePost = $auth->createPermission('removePost');
        $removePost->description = 'Remove post';
        $auth->add($removePost);

        // добавляем разрешение "subscribePost"
        $subscribePost = $auth->createPermission('subscribePost');
        $subscribePost->description = 'Subscribe post';
        $auth->add($subscribePost);

        // добавляем роль "guest" и даём роли разрешение "subscribePost"
        $guest = $auth->createRole('guest');
        $auth->add($guest);
        $auth->addChild($guest, $subscribePost);

        // добавляем роль "user" и даём роли разрешение "viewPost, createPost, updatePost, removePost"
        $user = $auth->createRole('user');
        $auth->add($user);
        $auth->addChild($user, $viewPost);
        $auth->addChild($user, $createPost);
        $auth->addChild($user, $updatePost);
        $auth->addChild($user, $removePost);
    }

}
