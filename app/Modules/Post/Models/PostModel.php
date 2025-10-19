<?php
namespace App\Modules\Post\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table         = 'posts';
    protected $allowedFields = ['title', 'content', 'user_id'];
    protected $useTimestamps = true;
}
