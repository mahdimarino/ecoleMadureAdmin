<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DiscussionPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'is_announcement',
    ];

    protected $casts = [
        'is_announcement' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies()
    {
        return $this->hasMany(DiscussionReply::class, 'post_id')
            ->with(['user', 'attachments'])
            ->oldest();
    }

    public function attachments()
    {
        return $this->hasMany(DiscussionAttachment::class, 'post_id');
    }
}
