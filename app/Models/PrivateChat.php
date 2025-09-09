<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrivateChat extends Model
{
    /** @use HasFactory<\Database\Factories\PrivateChatFactory> */
    use HasFactory;


    protected $fillable = [
        'sender_id',
        'reciever_id',
    ];

    public function messages()
    {
        return $this->morphMany(Message::class, 'messageable');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function reciever()
    {
        return $this->belongsTo(User::class, 'reciever_id');
    }
}
