<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_ip',
        'user_agent',
        'status',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function enquiry()
    {
        return $this->hasOne(Enquiry::class);
    }
}
