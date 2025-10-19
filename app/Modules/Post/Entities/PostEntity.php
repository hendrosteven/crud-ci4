<?php
namespace App\Modules\Post\Entities;

use CodeIgniter\Entity\Entity;

class PostEntity extends Entity
{
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id'      => 'integer',
        'user_id' => 'integer',
    ];

    // Accessor (getter)
    public function getSummary(): string
    {
        return mb_strimwidth($this->attributes['content'] ?? '', 0, 100, '...');
    }

    // Mutator (setter)
    public function setTitle(string $title): void
    {
        $this->attributes['title'] = ucfirst($title);
    }

    // Example custom method
    public function authorName(): string
    {
        return $this->attributes['author_name'] ?? 'Unknown';
    }
}
