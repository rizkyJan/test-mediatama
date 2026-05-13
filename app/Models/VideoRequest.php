<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoRequest extends Model
{
    protected $fillable = [
        'user_id',
        'video_id',
        'status'
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function premission()
    {
        return $this->hasOne(Premission::class);
    }
}
