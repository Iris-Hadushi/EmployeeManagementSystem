<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';

    protected $fillable = ['user_id', 'text'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getTimeAttribute()
    {
        return date('d M Y, H:i:s', strtotime($this->attributes['created_at']));
    }
}
