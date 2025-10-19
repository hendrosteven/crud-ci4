<?php
namespace App\Modules\Post\Factories;

use App\Modules\Post\Entities\PostEntity;
use App\Modules\Post\Models\PostModel;

class PostFactory
{
    public static function make(array $data, int $userId): array
    {
        return [
            'title'   => trim($data['title']),
            'content' => trim($data['content']),
            'user_id' => $userId,
        ];
    }

    public static function create(array $data, int $userId)
    {
        $model = new PostModel();
        $post  = new PostEntity([
            'title'   => trim($data['title']),
            'content' => trim($data['content']),
            'user_id' => $userId,
        ]);
        return $model->save($post);
    }
}
