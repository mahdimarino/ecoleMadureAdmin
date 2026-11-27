<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DiscussionReply extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(DiscussionPost::class, 'post_id');
    }

    public function attachments()
    {
        return $this->hasMany(DiscussionAttachment::class, 'reply_id');
    }
}
