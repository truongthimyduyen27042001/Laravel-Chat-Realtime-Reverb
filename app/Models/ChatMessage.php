<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    //
    protected $fillable = [
        'sender_id',
        'receive_id',
        'message',
    ];

    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receive() {
        return $this->belongsTo(User::class, 'receive_id');
    }
}
