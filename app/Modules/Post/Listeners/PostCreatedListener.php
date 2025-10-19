<?php
namespace App\Modules\Post\Listeners;

class PostCreatedListener
{
    public static function handle(array $post): void
    {
        log_message('info', '📝 New post created: ' . $post['title']);

        // Example: trigger a notification or email here
        // service('notification')->send(
        //     'New Post Created',
        //     'Post titled "' . $post['title'] . '" has been created.'
        // );
    }
}
