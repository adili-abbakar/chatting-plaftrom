<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupChat extends Model
{
    /** @use HasFactory<\Database\Factories\GroupChatFactory> */
    use HasFactory;

    protected $fillable = [];

    public function messages(){
        return $this->morphMany(Message::class, 'messageable');
    }

    public function users(){
        return $this->belongsTo(User::class);
    }

}
