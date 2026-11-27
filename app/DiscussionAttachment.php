<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DiscussionAttachment extends Model
{
    protected $fillable = [
        'post_id',
        'reply_id',
        'user_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function post()
    {
        return $this->belongsTo(DiscussionPost::class, 'post_id');
    }

    public function reply()
    {
        return $this->belongsTo(DiscussionReply::class, 'reply_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
