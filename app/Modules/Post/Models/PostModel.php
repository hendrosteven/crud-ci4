<?php
namespace App\Modules\Post\Models;

use App\Modules\Post\Entities\PostEntity;
use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table         = 'posts';
    protected $primaryKey    = 'id';
    protected $returnType    = PostEntity::class;
    protected $allowedFields = ['title', 'content', 'user_id'];
    protected $useTimestamps = true;
}
