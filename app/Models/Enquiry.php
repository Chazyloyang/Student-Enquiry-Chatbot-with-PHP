<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }
}
