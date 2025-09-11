<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    /** @use HasFactory<\Database\Factories\ChatFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'isPrivate'
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'chat_users');
    }
}
