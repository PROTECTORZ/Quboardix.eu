<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Server extends Model
{
    protected $fillable = [
        'name',
        'discord_link',
        'category', // ще го махнем по-късно
        'description',
        'is_vip',
        'bumps',
        'user_id',
        'type',
        'website_url'
    ];

    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}