<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPost extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'image_path',
        'video_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
