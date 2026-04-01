<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TagList extends Model
{
    protected $table = 'tag_list';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function blogPosts(): BelongsToMany
    {
        return $this->belongsToMany(BlogPost::class, 'blog_tag_list', 'tag_list_id', 'blog_post_id')
            ->withTimestamps();
    }
}
